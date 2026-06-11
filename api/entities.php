<?php
/**
 * Dreamverse Entity API
 * CRUD operations for entities
 */

require_once __DIR__ . '/../config.php';
setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        // List all entities
        $index = json_decode(file_get_contents(ENTITIES_INDEX), true) ?: [];
        echo json_encode(['success' => true, 'entities' => $index]);
        break;
        
    case 'get':
        // Get single entity
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'error' => 'Entity ID required']);
            exit;
        }
        
        $entityPath = ENTITIES_PATH . '/' . $id . '/metadata.json';
        if (!file_exists($entityPath)) {
            echo json_encode(['success' => false, 'error' => 'Entity not found']);
            exit;
        }
        
        $entity = json_decode(file_get_contents($entityPath), true);
        echo json_encode(['success' => true, 'entity' => $entity]);
        break;
        
    case 'exists':
        // Check if entity exists
        $id = $_GET['id'] ?? null;
        $index = json_decode(file_get_contents(ENTITIES_INDEX), true) ?: [];
        echo json_encode(['success' => true, 'exists' => isset($index[$id])]);
        break;
        
    case 'save':
        // Save new entity
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || !isset($input['id'])) {
            echo json_encode(['success' => false, 'error' => 'Invalid entity data']);
            exit;
        }
        
        $id = preg_replace('/[^a-z0-9_-]/', '', strtolower($input['id']));
        $entityDir = ENTITIES_PATH . '/' . $id;
        
        // Create entity directory
        if (!file_exists($entityDir)) {
            mkdir($entityDir, 0755, true);
        }
        
        // Save metadata
        $metadata = [
            'id' => $id,
            'name' => $input['name'] ?? $id,
            'category' => $input['category'] ?? 'unknown',
            'subcategory' => $input['subcategory'] ?? null,
            'description' => $input['description'] ?? '',
            'blueprintVersion' => $input['blueprintVersion'] ?? 1,
            'bodyPlan' => $input['bodyPlan'] ?? ($input['visuals']['bodyPlan'] ?? null),
            'habitat' => $input['habitat'] ?? [],
            'diet' => $input['diet'] ?? null,
            'abilities' => $input['abilities'] ?? [],
            'traits' => $input['traits'] ?? [],
            'components' => $input['components'] ?? [],
            'stats' => $input['stats'] ?? [],
            'visuals' => $input['visuals'] ?? [],
            'audio' => $input['audio'] ?? [],
            'behavior' => $input['behavior'] ?? [],
            'spawnable' => $input['spawnable'] ?? true,
            'createdAt' => date('c'),
            'usageCount' => 0
        ];
        
        file_put_contents($entityDir . '/metadata.json', json_encode($metadata, JSON_PRETTY_PRINT));
        
        // Update index
        $index = json_decode(file_get_contents(ENTITIES_INDEX), true) ?: [];
        $index[$id] = [
            'name' => $metadata['name'],
            'category' => $metadata['category'],
            'createdAt' => $metadata['createdAt']
        ];
        file_put_contents(ENTITIES_INDEX, json_encode($index, JSON_PRETTY_PRINT));
        
        echo json_encode(['success' => true, 'entity' => $metadata]);
        break;
        
    case 'increment':
        // Increment usage count
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'error' => 'Entity ID required']);
            exit;
        }
        
        $entityPath = ENTITIES_PATH . '/' . $id . '/metadata.json';
        if (file_exists($entityPath)) {
            $entity = json_decode(file_get_contents($entityPath), true);
            $entity['usageCount'] = ($entity['usageCount'] ?? 0) + 1;
            file_put_contents($entityPath, json_encode($entity, JSON_PRETTY_PRINT));
            echo json_encode(['success' => true, 'usageCount' => $entity['usageCount']]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Entity not found']);
        }
        break;
        
    case 'search':
        // Search entities by keyword
        $query = strtolower($_GET['q'] ?? '');
        $index = json_decode(file_get_contents(ENTITIES_INDEX), true) ?: [];
        
        $results = [];
        foreach ($index as $id => $data) {
            if (strpos($id, $query) !== false || strpos(strtolower($data['name']), $query) !== false) {
                $results[$id] = $data;
            }
        }
        
        echo json_encode(['success' => true, 'results' => $results]);
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
}
