<?php
/**
 * Dreamverse Interaction Engine API
 * AI-powered dynamic interaction system
 * 
 * This system allows unlimited interactions by:
 * 1. Checking cached rules first (fast)
 * 2. Asking AI for new interactions (when no rule exists)
 * 3. Saving new rules for future use (learning)
 */

require_once __DIR__ . '/../config.php';
setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Paths
define('RULES_PATH', __DIR__ . '/../interactions/rules.json');

// Ensure rules file exists
if (!file_exists(RULES_PATH)) {
    file_put_contents(RULES_PATH, json_encode([
        '_meta' => [
            'description' => 'Dreamverse AI-Generated Interaction Rules Database',
            'version' => '1.0',
            'totalRules' => 0,
            'lastUpdated' => null
        ],
        'rules' => []
    ], JSON_PRETTY_PRINT));
}

$action = $_GET['action'] ?? 'query';

switch ($action) {
    case 'query':
        // Query for interaction - check cache first, then AI
        handleInteractionQuery();
        break;
        
    case 'get_rules':
        // Get all cached rules
        $rules = json_decode(file_get_contents(RULES_PATH), true);
        echo json_encode(['success' => true, 'rules' => $rules]);
        break;
        
    case 'clear_rules':
        // Clear all rules (admin only)
        $emptyRules = [
            '_meta' => [
                'description' => 'Dreamverse AI-Generated Interaction Rules Database',
                'version' => '1.0',
                'totalRules' => 0,
                'lastUpdated' => date('c')
            ],
            'rules' => []
        ];
        file_put_contents(RULES_PATH, json_encode($emptyRules, JSON_PRETTY_PRINT));
        echo json_encode(['success' => true, 'message' => 'Rules cleared']);
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
}

/**
 * Handle interaction query
 * 1. Generate a unique key for this interaction
 * 2. Check if rule exists in cache
 * 3. If not, ask AI and save the rule
 */
function handleInteractionQuery() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        echo json_encode(['success' => false, 'error' => 'No input provided']);
        return;
    }
    
    $entity = $input['entity'] ?? null;           // The entity performing action
    $context = $input['context'] ?? [];           // Nearby entities, biome, etc.
    $action = $input['action'] ?? 'decide';       // What kind of decision needed
    
    if (!$entity) {
        echo json_encode(['success' => false, 'error' => 'Entity required']);
        return;
    }
    
    // Generate interaction key
    $interactionKey = generateInteractionKey($entity, $context, $action);
    
    // Check cache first
    $rules = json_decode(file_get_contents(RULES_PATH), true);
    
    if (isset($rules['rules'][$interactionKey])) {
        // Rule exists! Return cached result
        $cachedRule = $rules['rules'][$interactionKey];
        $cachedRule['fromCache'] = true;
        $cachedRule['cacheHits'] = ($cachedRule['cacheHits'] ?? 0) + 1;
        
        // Update hit count
        $rules['rules'][$interactionKey] = $cachedRule;
        file_put_contents(RULES_PATH, json_encode($rules, JSON_PRETTY_PRINT));
        
        echo json_encode([
            'success' => true,
            'interaction' => $cachedRule,
            'cached' => true
        ]);
        return;
    }
    
    // No cached rule - ask AI
    $aiResult = askAIForInteraction($entity, $context, $action);
    
    if ($aiResult['success']) {
        // Save new rule to cache
        $newRule = [
            'key' => $interactionKey,
            'entity' => $entity['id'],
            'contextSignature' => getContextSignature($context),
            'action' => $action,
            'result' => $aiResult['interaction'],
            'createdAt' => date('c'),
            'cacheHits' => 0
        ];
        
        $rules['rules'][$interactionKey] = $newRule;
        $rules['_meta']['totalRules'] = count($rules['rules']);
        $rules['_meta']['lastUpdated'] = date('c');
        
        file_put_contents(RULES_PATH, json_encode($rules, JSON_PRETTY_PRINT));
        
        echo json_encode([
            'success' => true,
            'interaction' => $newRule,
            'cached' => false,
            'message' => 'New interaction learned!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => $aiResult['error'] ?? 'AI failed to generate interaction'
        ]);
    }
}

/**
 * Generate a unique key for this interaction scenario
 */
function generateInteractionKey($entity, $context, $action) {
    $entityId = $entity['id'] ?? 'unknown';
    $entityState = $entity['state'] ?? 'idle';
    
    // Sort nearby entities for consistent key
    $nearbyTypes = [];
    if (isset($context['nearbyEntities']) && is_array($context['nearbyEntities'])) {
        foreach ($context['nearbyEntities'] as $nearby) {
            $nearbyTypes[] = $nearby['id'] ?? 'unknown';
        }
        sort($nearbyTypes);
    }
    $nearbyStr = implode('_', array_unique($nearbyTypes));
    
    // Include biome
    $biome = $context['biome'] ?? 'unknown';
    
    // Include needs if critical
    $needsStr = '';
    if (isset($entity['needs'])) {
        $criticalNeeds = [];
        foreach ($entity['needs'] as $need => $value) {
            if ($value < 30) {
                $criticalNeeds[] = $need . '_low';
            } elseif ($value > 80) {
                $criticalNeeds[] = $need . '_high';
            }
        }
        sort($criticalNeeds);
        $needsStr = implode('_', $criticalNeeds);
    }
    
    // Build key
    $keyParts = [$entityId, $action, $biome];
    if ($nearbyStr) $keyParts[] = 'near_' . $nearbyStr;
    if ($needsStr) $keyParts[] = $needsStr;
    
    return implode(':', $keyParts);
}

/**
 * Get a simplified signature of context for comparison
 */
function getContextSignature($context) {
    return [
        'biome' => $context['biome'] ?? 'unknown',
        'nearbyTypes' => array_unique(array_map(function($e) {
            return $e['id'] ?? 'unknown';
        }, $context['nearbyEntities'] ?? []))
    ];
}

/**
 * Ask AI for interaction decision
 */
function askAIForInteraction($entity, $context, $action) {
    $systemPrompt = <<<PROMPT
Sen Dreamverse oyununun Etkileşim Zekasısın. Varlıkların ne yapması gerektiğine karar veriyorsun.

GÖREV:
Verilen varlık ve çevre bilgisine göre, mantıklı ve gerçekçi bir etkileşim/davranış öner.

KURALLAR:
1. Fizik ve mantık kurallarına uy (ateş yakar, su söndürür, vs.)
2. Varlığın doğasına uygun davran (ejderha ateş püskürtür, kurt avlanır, vs.)
3. Hayatta kalma öncelikli (açlık > sosyal ihtiyaçlar)
4. Yaratıcı ol ama tutarlı kal

ÇIKTI FORMATI (JSON):
{
    "action": "eylem_tipi",
    "target": "hedef veya null",
    "effect": {
        "type": "efekt_tipi",
        "params": {}
    },
    "duration": 1000,
    "priority": 1-10,
    "description": "Ne oluyor açıklaması",
    "spawns": [
        {
            "entityId": "oluşturulacak_varlık",
            "position": "relative veya absolute",
            "offset": {"x": 0, "y": 0}
        }
    ],
    "affects": [
        {
            "target": "hedef_tipi",
            "effect": "etki_tipi",
            "value": 10
        }
    ]
}

EYLEM TİPLERİ:
- idle: Bekle
- move: Hareket et
- attack: Saldır
- flee: Kaç
- eat: Ye
- drink: İç
- rest: Dinlen
- interact: Etkileşim
- create: Oluştur (ateş püskür, yumurta bırak, vs.)
- transform: Dönüş (büyü, yaşlan, vs.)
- communicate: İletişim (ses çıkar, sinyal ver)

EFEKT TİPLERİ:
- damage: Hasar ver
- heal: İyileştir
- buff: Güçlendir
- debuff: Zayıflat
- spawn: Varlık oluştur
- destroy: Yok et
- spread: Yayıl
- none: Efekt yok

ÖRNEKLER:

1. Ejderha + Orman yakınında:
{"action":"create","target":null,"effect":{"type":"spawn","params":{"entityId":"fire","count":3,"spread":50}},"duration":2000,"priority":7,"description":"Ejderha ateş püskürtüyor!","spawns":[{"entityId":"fire","position":"relative","offset":{"x":30,"y":0}}],"affects":[]}

2. Kurt + Tavuk yakınında + Aç:
{"action":"attack","target":"chicken","effect":{"type":"damage","params":{"amount":20}},"duration":500,"priority":9,"description":"Kurt tavuğa saldırıyor!","spawns":[],"affects":[{"target":"chicken","effect":"damage","value":20}]}

3. İnsan + Su kenarında + Susuz:
{"action":"drink","target":"water","effect":{"type":"none","params":{}},"duration":2000,"priority":8,"description":"Su içiyor","spawns":[],"affects":[{"target":"self","effect":"thirst","value":30}]}

ŞİMDİ: Verilen durumu analiz et ve uygun etkileşimi JSON olarak döndür.
PROMPT;

    $userMessage = json_encode([
        'entity' => $entity,
        'context' => $context,
        'action' => $action
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    // Call OpenRouter API
    $data = [
        'model' => AI_MODEL,
        'messages' => [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userMessage]
        ],
        'temperature' => 0.7,
        'max_tokens' => 1000
    ];

    $ch = curl_init(OPENROUTER_API_URL);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . OPENROUTER_API_KEY,
            'HTTP-Referer: http://localhost',
            'X-Title: Dreamverse'
        ]
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return ['success' => false, 'error' => 'cURL error: ' . $error];
    }

    $decoded = json_decode($response, true);

    if ($httpCode !== 200) {
        return [
            'success' => false,
            'error' => $decoded['error']['message'] ?? 'API error: ' . $httpCode
        ];
    }

    if (isset($decoded['choices'][0]['message']['content'])) {
        $aiContent = $decoded['choices'][0]['message']['content'];
        
        // Clean up response
        $aiContent = preg_replace('/```json\s*/', '', $aiContent);
        $aiContent = preg_replace('/```\s*/', '', $aiContent);
        $aiContent = trim($aiContent);
        
        $parsed = json_decode($aiContent, true);
        
        if ($parsed) {
            return ['success' => true, 'interaction' => $parsed];
        } else {
            return ['success' => false, 'error' => 'Failed to parse AI response', 'raw' => $aiContent];
        }
    }

    return ['success' => false, 'error' => 'Unexpected API response'];
}
