<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataLatih;
use App\Models\RuleC45;

class C45EngineController extends Controller
{
    public function generateRules()
    {
        $dataLatih = DataLatih::all()->toArray();
        if (empty($dataLatih)) {
            return redirect()->back()->with('error', 'Data Latih masih kosong.');
        }

        // Clear existing rules safely bypassing foreign key checks
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        RuleC45::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // Attributes list
        $attributes = ['nilai_rata_rata', 'kehadiran', 'keaktifan', 'sikap'];

        // Build tree recursively
        $tree = $this->buildTree($dataLatih, $attributes);

        // Extract rules from tree
        $rules = [];
        $this->extractRules($tree, [], $rules);

        // Save rules to DB
        foreach ($rules as $r) {
            RuleC45::create([
                'user_id' => auth()->id(),
                'rule_condition' => $r['condition'],
                'keputusan' => $r['keputusan']
            ]);
        }

        return redirect()->back()->with('success', 'Rules C4.5 berhasil digenerate dari ' . count($dataLatih) . ' data latih.');
    }

    private function buildTree(array $data, array $attributes)
    {
        $classes = array_column($data, 'keputusan_akhir');
        $uniqueClasses = array_unique($classes);

        // 1. If all samples belong to the same class, return leaf node
        if (count($uniqueClasses) === 1) {
            return ['type' => 'leaf', 'value' => reset($uniqueClasses)];
        }

        // 2. If no attributes left, return leaf with majority class
        if (empty($attributes)) {
            return ['type' => 'leaf', 'value' => $this->getMajorityClass($classes)];
        }

        // 3. Find the best attribute to split on using Gain Ratio
        $bestAttribute = null;
        $maxGainRatio = -1;

        $baseEntropy = $this->calculateEntropy($classes);

        foreach ($attributes as $attr) {
            $gainRatio = $this->calculateGainRatio($data, $attr, $baseEntropy);
            if ($gainRatio > $maxGainRatio) {
                $maxGainRatio = $gainRatio;
                $bestAttribute = $attr;
            }
        }

        // If no best attribute found (e.g. gain is 0), return majority class
        if ($bestAttribute === null || $maxGainRatio <= 0) {
            return ['type' => 'leaf', 'value' => $this->getMajorityClass($classes)];
        }

        // 4. Split dataset on best attribute
        $node = [
            'type' => 'node',
            'attribute' => $bestAttribute,
            'branches' => []
        ];

        // Get unique values for this attribute in the current dataset
        $attrValues = array_unique(array_column($data, $bestAttribute));
        $remainingAttributes = array_diff($attributes, [$bestAttribute]);

        foreach ($attrValues as $val) {
            $subset = array_filter($data, function($row) use ($bestAttribute, $val) {
                return $row[$bestAttribute] === $val;
            });

            if (empty($subset)) {
                $node['branches'][$val] = ['type' => 'leaf', 'value' => $this->getMajorityClass($classes)];
            } else {
                $node['branches'][$val] = $this->buildTree(array_values($subset), array_values($remainingAttributes));
            }
        }

        return $node;
    }

    private function getMajorityClass(array $classes)
    {
        $counts = array_count_values($classes);
        arsort($counts);
        return array_key_first($counts);
    }

    private function calculateEntropy(array $classes)
    {
        $total = count($classes);
        if ($total === 0) return 0;

        $counts = array_count_values($classes);
        $entropy = 0;

        foreach ($counts as $count) {
            $p = $count / $total;
            $entropy -= $p * log($p, 2);
        }

        return $entropy;
    }

    private function calculateGainRatio(array $data, $attribute, $baseEntropy)
    {
        $total = count($data);
        if ($total === 0) return 0;

        // Group data by attribute value
        $grouped = [];
        foreach ($data as $row) {
            $grouped[$row[$attribute]][] = $row['keputusan_akhir'];
        }

        $splitEntropy = 0;
        $splitInfo = 0;

        foreach ($grouped as $val => $subsetClasses) {
            $subCount = count($subsetClasses);
            $p = $subCount / $total;
            $splitEntropy += $p * $this->calculateEntropy($subsetClasses);
            $splitInfo -= $p * log($p, 2);
        }

        $gain = $baseEntropy - $splitEntropy;

        // Avoid division by zero
        if ($splitInfo == 0) return 0;

        return $gain / $splitInfo;
    }

    private function extractRules($node, array $currentPath, array &$rules)
    {
        if ($node['type'] === 'leaf') {
            $rules[] = [
                'condition' => implode(' AND ', $currentPath),
                'keputusan' => $node['value']
            ];
            return;
        }

        foreach ($node['branches'] as $val => $childNode) {
            $newPath = $currentPath;
            $newPath[] = "{$node['attribute']} = '{$val}'";
            $this->extractRules($childNode, $newPath, $rules);
        }
    }
}
