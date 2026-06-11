<?php
/**
 * Dream Verse - Worlds API
 * Handles saving, loading, and listing worlds
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Worlds storage directory
$worldsDir = __DIR__ . '/../data/worlds/';

// Ensure directory exists
if (!file_exists($worldsDir)) {
    mkdir($worldsDir, 0777, true);
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'list':
        listWorlds();
        break;
    case 'load':
        loadWorld();
        break;
    case 'save':
        saveWorld();
        break;
    case 'delete':
        deleteWorld();
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
}

/**
 * List all saved worlds
 */
function listWorlds() {
    global $worldsDir;
    
    $worlds = [];
    
    if (is_dir($worldsDir)) {
        $files = glob($worldsDir . '*.json');
        
        foreach ($files as $file) {
            $data = json_decode(file_get_contents($file), true);
            if ($data) {
                $worlds[] = [
                    'id' => pathinfo($file, PATHINFO_FILENAME),
                    'name' => $data['name'] ?? 'Unnamed World',
                    'seed' => $data['seed'] ?? 0,
                    'createdAt' => $data['createdAt'] ?? null,
                    'lastPlayed' => $data['lastPlayed'] ?? null,
                    'dayCount' => $data['dayCount'] ?? 1,
                    'gameTime' => $data['gameTime'] ?? 0,
                    'preview' => $data['preview'] ?? null
                ];
            }
        }
        
        // Sort by last played date (newest first)
        usort($worlds, function($a, $b) {
            return strtotime($b['lastPlayed'] ?? '1970-01-01') - strtotime($a['lastPlayed'] ?? '1970-01-01');
        });
    }
    
    echo json_encode(['success' => true, 'worlds' => $worlds]);
}

/**
 * Load a specific world
 */
function loadWorld() {
    global $worldsDir;
    
    $id = $_GET['id'] ?? '';
    
    if (empty($id)) {
        echo json_encode(['error' => 'World ID required']);
        return;
    }
    
    $filePath = $worldsDir . preg_replace('/[^a-zA-Z0-9_-]/', '', $id) . '.json';
    
    if (!file_exists($filePath)) {
        echo json_encode(['error' => 'World not found']);
        return;
    }
    
    $data = json_decode(file_get_contents($filePath), true);
    
    if (!$data) {
        echo json_encode(['error' => 'Failed to load world data']);
        return;
    }
    
    echo json_encode(['success' => true, 'world' => $data]);
}

/**
 * Save world data
 */
function saveWorld() {
    global $worldsDir;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        echo json_encode(['error' => 'Invalid data']);
        return;
    }
    
    $id = $input['id'] ?? null;
    $isNew = empty($id);
    
    // Generate new ID if needed
    if ($isNew) {
        $id = 'world_' . time() . '_' . mt_rand(1000, 9999);
    }
    
    $id = preg_replace('/[^a-zA-Z0-9_-]/', '', $id);
    $filePath = $worldsDir . $id . '.json';
    
    // Prepare world data with ALL game state
    $worldData = [
        'id' => $id,
        'name' => $input['name'] ?? 'Unnamed World',
        'seed' => floatval($input['seed'] ?? mt_rand(0, 10000)),
        'createdAt' => $input['createdAt'] ?? date('c'),
        'lastPlayed' => date('c'),
        'dayCount' => intval($input['dayCount'] ?? 1),
        'gameTime' => floatval($input['gameTime'] ?? 0),
        'camera' => $input['camera'] ?? null,
        'timeSpeed' => intval($input['timeSpeed'] ?? 1),
        'preview' => $input['preview'] ?? null,
        
        // ENTITY DATA - Save all living entities
        'entities' => $input['entities'] ?? [],
        
        // TRIBE DATA - Save all tribes
        'tribes' => $input['tribes'] ?? [],
        
        // SETTLEMENT DATA - Save all settlements
        'settlements' => $input['settlements'] ?? [],

        // GOD ENGINE DATA - Persistent species blueprints and world rules
        'speciesRegistry' => $input['speciesRegistry'] ?? [],
        'worldRules' => $input['worldRules'] ?? [],
        
        // Statistics
        'stats' => [
            'totalEntities' => count($input['entities'] ?? []),
            'totalTribes' => count($input['tribes'] ?? []),
            'totalSettlements' => count($input['settlements'] ?? []),
            'totalSpeciesRules' => count($input['speciesRegistry'] ?? []),
            'totalWorldRules' => count($input['worldRules'] ?? []),
            'savedAt' => date('c')
        ]
    ];
    
    if (file_put_contents($filePath, json_encode($worldData, JSON_PRETTY_PRINT))) {
        echo json_encode([
            'success' => true, 
            'id' => $id, 
            'savedEntities' => count($input['entities'] ?? []),
            'savedTribes' => count($input['tribes'] ?? []),
            'savedSettlements' => count($input['settlements'] ?? []),
            'savedSpeciesRules' => count($input['speciesRegistry'] ?? []),
            'savedWorldRules' => count($input['worldRules'] ?? [])
        ]);
    } else {
        echo json_encode(['error' => 'Failed to save world']);
    }
}

/**
 * Delete a world
 */
function deleteWorld() {
    global $worldsDir;
    
    $id = $_GET['id'] ?? '';
    
    if (empty($id)) {
        echo json_encode(['error' => 'World ID required']);
        return;
    }
    
    $filePath = $worldsDir . preg_replace('/[^a-zA-Z0-9_-]/', '', $id) . '.json';
    
    if (!file_exists($filePath)) {
        echo json_encode(['error' => 'World not found']);
        return;
    }
    
    if (unlink($filePath)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Failed to delete world']);
    }
}
?>
