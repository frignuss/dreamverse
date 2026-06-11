<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dream Verse</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { width: 100%; height: 100%; overflow: hidden; background: #0a1520; font-family: 'Inter', sans-serif; }
        #gameCanvas { display: block; cursor: grab; image-rendering: pixelated; }
        #gameCanvas:active { cursor: grabbing; }
        #loader {
            position: fixed; inset: 0;
            background: linear-gradient(135deg, #0a1520 0%, #1a2a40 100%);
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            color: #fff; z-index: 9999;
        }
        #loader h2 { letter-spacing: 3px; font-weight: 300; margin-bottom: 15px; font-size: 1rem; }
        .pbar { width: 200px; height: 4px; background: #222; border-radius: 2px; }
        .pfill { height: 100%; width: 0; background: linear-gradient(90deg, #6200EA, #00bcd4); border-radius: 2px; transition: width 0.1s; }
        
        .game-ui { position: fixed; inset: 0; pointer-events: none; z-index: 100; }
        
        .top-bar {
            position: absolute; top: 15px; left: 50%; transform: translateX(-50%);
            display: flex; gap: 10px; pointer-events: auto;
        }
        .ui-panel {
            background: rgba(10, 20, 30, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 10px 16px; border-radius: 10px;
            color: #fff; font-size: 0.8rem;
            display: flex; align-items: center; gap: 8px;
        }
        .ui-panel ion-icon { font-size: 1.1rem; color: #6200EA; }
        .ui-panel strong { color: #00bcd4; }
        
        /* Time Controls */
        .time-controls {
            position: absolute; top: 15px; right: 15px;
            display: flex; gap: 6px; pointer-events: auto;
        }
        .time-btn {
            width: 36px; height: 36px;
            background: rgba(10, 20, 30, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            color: #888; font-size: 0.7rem; font-weight: 600;
            cursor: pointer; transition: all 0.2s;
            display: flex; align-items: center; justify-content: center;
        }
        .time-btn:hover { color: #fff; border-color: rgba(255,255,255,0.3); }
        .time-btn.active { color: #00bcd4; border-color: #00bcd4; background: rgba(0, 188, 212, 0.15); }
        .time-btn ion-icon { font-size: 1rem; }
        
        /* Audio Controls */
        .audio-controls {
            position: absolute; bottom: 80px; right: 15px;
            display: flex; flex-direction: column; gap: 8px; pointer-events: auto;
        }
        .audio-btn {
            width: 44px; height: 44px;
            background: rgba(10, 20, 30, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            color: #888; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.3s;
        }
        .audio-btn:hover { color: #fff; border-color: rgba(255,255,255,0.3); }
        .audio-btn.playing { color: #00bcd4; border-color: #00bcd4; }
        .audio-btn ion-icon { font-size: 1.3rem; }
        .volume-slider {
            width: 44px; height: 100px;
            background: rgba(10, 20, 30, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 10px 0;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; transform: translateY(10px);
            transition: all 0.3s; pointer-events: none;
        }
        .audio-controls:hover .volume-slider { opacity: 1; transform: translateY(0); pointer-events: auto; }
        .volume-slider input {
            -webkit-appearance: none;
            width: 80px; height: 4px;
            background: #333; border-radius: 2px;
            transform: rotate(-90deg);
        }
        .volume-slider input::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 14px; height: 14px;
            background: #00bcd4; border-radius: 50%;
            cursor: pointer;
        }
        
        /* Day/Night indicator */
        .time-display {
            position: absolute; top: 15px; left: 15px;
            pointer-events: auto;
        }
        .time-info {
            background: rgba(10, 20, 30, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 10px 16px; border-radius: 10px;
            color: #fff; font-size: 0.8rem;
            display: flex; align-items: center; gap: 10px;
        }
        .sun-moon { font-size: 1.3rem; }
        .time-text { display: flex; flex-direction: column; gap: 2px; }
        .time-text span:first-child { font-weight: 600; color: #00bcd4; }
        .time-text span:last-child { font-size: 0.7rem; color: #888; }
        
        .toolbar-left {
            position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            display: flex; flex-direction: column; gap: 6px; pointer-events: auto;
        }
        .tool-btn {
            width: 40px; height: 40px;
            background: rgba(10, 20, 30, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px; color: #888;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 1.1rem; transition: all 0.2s;
        }
        .tool-btn:hover, .tool-btn.active { color: #fff; border-color: #6200EA; background: rgba(98, 0, 234, 0.3); }
        
        .control-center {
            position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%);
            pointer-events: auto;
        }
        .ai-input-wrapper {
            display: flex;
            background: rgba(10, 20, 30, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 25px; overflow: hidden; width: 400px;
        }
        .ai-input {
            flex: 1; background: transparent; border: none;
            padding: 12px 20px; color: #fff; font-size: 0.85rem;
        }
        .ai-input:focus { outline: none; }
        .ai-input::placeholder { color: #555; }
        .action-btn {
            background: linear-gradient(135deg, #6200EA, #9c27b0);
            border: none; width: 44px; color: #fff; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
        }
        .action-btn:hover { background: linear-gradient(135deg, #7c1fff, #b83dc9); }
        .action-btn ion-icon { font-size: 1.1rem; transition: transform 0.2s; }
        .action-btn:active ion-icon { transform: scale(0.9); }
        
        /* AI Response */
        .ai-response {
            margin-top: 10px;
            padding: 8px 16px;
            background: rgba(10, 20, 30, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px;
            color: #00bcd4;
            font-size: 0.85rem;
            text-align: center;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s;
            pointer-events: none;
        }
        .ai-response.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Wider input on larger screens */
        @media (min-width: 768px) {
            .ai-input-wrapper { width: 500px; }
        }
        
        /* Entity Inventory */
        .entity-inventory {
            position: absolute;
            left: 70px;
            top: 15px;
            width: 280px;
            max-height: calc(100vh - 120px);
            background: rgba(10, 20, 30, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px;
            pointer-events: auto;
            display: flex;
            flex-direction: column;
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.3s ease;
            visibility: hidden;
        }
        .entity-inventory.visible {
            opacity: 1;
            transform: translateX(0);
            visibility: visible;
        }
        .inventory-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .inventory-header h3 {
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .inventory-header h3 ion-icon { color: #6200EA; }
        .inventory-close {
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            padding: 4px;
            display: flex;
            transition: color 0.2s;
        }
        .inventory-close:hover { color: #fff; }
        
        .inventory-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding: 10px 12px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .filter-btn {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px;
            color: #888;
            font-size: 0.7rem;
            padding: 4px 10px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .filter-btn:hover { color: #fff; border-color: rgba(255,255,255,0.2); }
        .filter-btn.active {
            background: rgba(98, 0, 234, 0.3);
            border-color: #6200EA;
            color: #fff;
        }
        
        .inventory-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            padding: 12px;
            overflow-y: auto;
            max-height: 400px;
        }
        .inventory-grid::-webkit-scrollbar { width: 4px; }
        .inventory-grid::-webkit-scrollbar-track { background: transparent; }
        .inventory-grid::-webkit-scrollbar-thumb { background: #333; border-radius: 2px; }
        
        .inventory-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 30px 20px;
            color: #555;
        }
        .inventory-empty ion-icon { font-size: 2rem; margin-bottom: 10px; }
        .inventory-empty p { margin-bottom: 5px; }
        .inventory-empty small { font-size: 0.7rem; color: #444; }
        
        .entity-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 10px;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }
        .entity-card:hover {
            background: rgba(98, 0, 234, 0.2);
            border-color: #6200EA;
            transform: scale(1.05);
        }
        .entity-card.selected {
            background: rgba(0, 188, 212, 0.2);
            border-color: #00bcd4;
        }
        .entity-card .icon {
            width: 36px;
            height: 36px;
            margin: 0 auto 6px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .entity-icon-canvas {
            width: 48px;
            height: 48px;
            margin: 0 auto 6px;
            border-radius: 8px;
            background: rgba(255,255,255,0.05);
            image-rendering: pixelated;
        }
        .entity-card .name {
            color: #fff;
            font-size: 0.7rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .entity-card .category {
            color: #666;
            font-size: 0.6rem;
            margin-top: 2px;
        }
        
        .inventory-footer {
            padding: 8px 12px;
            border-top: 1px solid rgba(255,255,255,0.05);
            text-align: center;
            color: #555;
            font-size: 0.7rem;
        }
        
        /* Placement Indicator */
        .placement-indicator {
            position: absolute;
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 188, 212, 0.9);
            padding: 10px 20px;
            border-radius: 25px;
            color: #fff;
            font-size: 0.85rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s;
        }
        .placement-indicator.visible {
            opacity: 1;
        }
        .placement-indicator span { font-weight: 600; }
        .placement-indicator small { font-size: 0.7rem; opacity: 0.8; }
        
        /* Placement mode cursor */
        #gameCanvas.placing {
            cursor: crosshair !important;
        }
        
        /* AI Brain Panel */
        .ai-brain-panel {
            position: absolute;
            right: 70px;
            top: 60px;
            width: 300px;
            max-height: calc(100vh - 100px);
            background: rgba(10, 20, 30, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px;
            pointer-events: auto;
            display: flex;
            flex-direction: column;
            opacity: 0;
            transform: translateX(20px);
            transition: all 0.3s ease;
            visibility: hidden;
        }
        .ai-brain-panel.visible {
            opacity: 1;
            transform: translateX(0);
            visibility: visible;
        }
        .brain-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .brain-header h3 {
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .brain-header h3 ion-icon { color: #ffcc00; }
        .brain-close {
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            padding: 4px;
            display: flex;
            transition: color 0.2s;
        }
        .brain-close:hover { color: #fff; }
        
        .brain-stats {
            display: flex;
            gap: 10px;
            padding: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .stat-item {
            flex: 1;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            padding: 10px;
            text-align: center;
        }
        .stat-value {
            display: block;
            font-size: 1.5rem;
            font-weight: 700;
            color: #00bcd4;
        }
        .stat-label {
            font-size: 0.65rem;
            color: #666;
            margin-top: 4px;
        }
        
        .brain-rules {
            flex: 1;
            overflow-y: auto;
            padding: 12px;
            max-height: 300px;
        }
        .brain-rules::-webkit-scrollbar { width: 4px; }
        .brain-rules::-webkit-scrollbar-track { background: transparent; }
        .brain-rules::-webkit-scrollbar-thumb { background: #333; border-radius: 2px; }
        
        .brain-empty {
            text-align: center;
            padding: 30px 20px;
            color: #555;
        }
        .brain-empty ion-icon { font-size: 2rem; margin-bottom: 10px; color: #ffcc00; }
        .brain-empty p { margin-bottom: 5px; }
        .brain-empty small { font-size: 0.7rem; color: #444; }
        
        .rule-item {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 8px;
            transition: all 0.2s;
        }
        .rule-item:hover {
            border-color: rgba(255, 204, 0, 0.3);
            background: rgba(255, 204, 0, 0.1);
        }
        .rule-key {
            font-size: 0.7rem;
            color: #888;
            margin-bottom: 4px;
            word-break: break-all;
        }
        .rule-action {
            font-size: 0.85rem;
            color: #fff;
            font-weight: 500;
        }
        .rule-meta {
            display: flex;
            justify-content: space-between;
            margin-top: 6px;
            font-size: 0.65rem;
            color: #666;
        }
        
        .brain-footer {
            display: flex;
            gap: 8px;
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        .brain-btn {
            flex: 1;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            color: #fff;
            padding: 8px;
            font-size: 0.75rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: all 0.2s;
        }
        .brain-btn:hover {
            background: rgba(255,255,255,0.15);
            border-color: rgba(255,255,255,0.2);
        }
        .brain-btn.danger:hover {
            background: rgba(255, 50, 50, 0.2);
            border-color: rgba(255, 50, 50, 0.4);
            color: #ff6666;
        }
        
        /* ===== ENTITY DETAIL PANEL ===== */
        .entity-detail-panel {
            position: fixed;
            right: 15px;
            bottom: 100px;
            width: 320px;
            max-height: 500px;
            background: rgba(10, 20, 30, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px;
            pointer-events: auto;
            display: flex;
            flex-direction: column;
            opacity: 0;
            transform: translateX(20px);
            transition: all 0.3s ease;
            visibility: hidden;
            z-index: 200;
            overflow: hidden;
        }
        .entity-detail-panel.visible {
            opacity: 1;
            transform: translateX(0);
            visibility: visible;
        }
        .entity-detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: linear-gradient(135deg, rgba(98, 0, 234, 0.3), rgba(0, 188, 212, 0.2));
        }
        .entity-detail-header h3 {
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .entity-detail-header .entity-gender {
            font-size: 0.8rem;
            padding: 2px 6px;
            border-radius: 10px;
            background: rgba(255,255,255,0.1);
        }
        .entity-detail-close {
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            padding: 4px;
            display: flex;
            transition: color 0.2s;
        }
        .entity-detail-close:hover { color: #fff; }
        
        .entity-detail-body {
            padding: 12px;
            overflow-y: auto;
            max-height: 400px;
        }
        
        .entity-prompt-section {
            padding: 10px;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 10px;
        }
        .prompt-input-group {
            display: flex;
            gap: 5px;
        }
        .prompt-input-group input {
            flex: 1;
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 6px;
            padding: 8px;
            color: #fff;
            font-size: 0.8rem;
        }
        .prompt-input-group button {
            background: #6200EA;
            border: none;
            border-radius: 6px;
            width: 32px;
            color: #fff;
            cursor: pointer;
        }
        
        .entity-detail-body::-webkit-scrollbar { width: 4px; }
        .entity-detail-body::-webkit-scrollbar-track { background: transparent; }
        .entity-detail-body::-webkit-scrollbar-thumb { background: #333; border-radius: 2px; }
        
        .detail-section {
            margin-bottom: 12px;
            padding: 10px;
            background: rgba(255,255,255,0.03);
            border-radius: 10px;
        }
        .detail-section-title {
            font-size: 0.7rem;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .detail-section-title ion-icon { font-size: 0.9rem; color: #00bcd4; }
        
        .need-bar {
            display: flex;
            align-items: center;
            margin-bottom: 6px;
        }
        .need-bar .label {
            width: 60px;
            font-size: 0.7rem;
            color: #888;
        }
        .need-bar .bar {
            flex: 1;
            height: 6px;
            background: rgba(255,255,255,0.1);
            border-radius: 3px;
            overflow: hidden;
        }
        .need-bar .fill {
            height: 100%;
            border-radius: 3px;
            transition: width 0.3s;
        }
        .need-bar .fill.hunger { background: linear-gradient(90deg, #ff6b6b, #ffa500); }
        .need-bar .fill.thirst { background: linear-gradient(90deg, #64b5f6, #1e90ff); }
        .need-bar .fill.energy { background: linear-gradient(90deg, #ffd700, #ffb300); }
        .need-bar .fill.social { background: linear-gradient(90deg, #ce93d8, #9c27b0); }
        .need-bar .fill.reproduction { background: linear-gradient(90deg, #f48fb1, #e91e63); }
        .need-bar .value {
            width: 35px;
            text-align: right;
            font-size: 0.7rem;
            color: #aaa;
        }
        
        .detail-stat {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
            font-size: 0.75rem;
        }
        .detail-stat .label { color: #888; }
        .detail-stat .value { color: #fff; }
        
        .tool-list {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 8px;
        }
        .tool-tag {
            padding: 3px 8px;
            background: rgba(255, 152, 0, 0.2);
            border: 1px solid rgba(255, 152, 0, 0.4);
            border-radius: 12px;
            font-size: 0.65rem;
            color: #ff9800;
        }
        
        .family-member {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px;
            background: rgba(255,255,255,0.05);
            border-radius: 8px;
            margin-bottom: 4px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .family-member:hover { background: rgba(255,255,255,0.1); }
        .family-member .icon { font-size: 1.2rem; }
        .family-member .info { flex: 1; }
        .family-member .name { font-size: 0.75rem; color: #fff; }
        .family-member .relation { font-size: 0.65rem; color: #888; }
        
        /* ===== WORLD STATS PANEL ===== */
        .world-stats-panel {
            position: absolute;
            right: 70px;
            top: 15px;
            width: 280px;
            max-height: calc(100vh - 120px);
            background: rgba(10, 20, 30, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px;
            pointer-events: auto;
            display: flex;
            flex-direction: column;
            opacity: 0;
            transform: translateX(20px);
            transition: all 0.3s ease;
            visibility: hidden;
        }
        .world-stats-panel.visible {
            opacity: 1;
            transform: translateX(0);
            visibility: visible;
        }
        .stats-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .stats-header h3 {
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .stats-header h3 ion-icon { color: #00bcd4; }
        .stats-close {
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            padding: 4px;
            display: flex;
            transition: color 0.2s;
        }
        .stats-close:hover { color: #fff; }
        
        .stats-body {
            padding: 12px;
            overflow-y: auto;
            max-height: 500px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin-bottom: 12px;
        }
        .stat-card {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            padding: 12px;
            text-align: center;
        }
        .stat-card.primary { background: linear-gradient(135deg, rgba(98, 0, 234, 0.2), rgba(156, 39, 176, 0.2)); }
        .stat-card .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #00bcd4;
        }
        .stat-card .stat-label {
            font-size: 0.65rem;
            color: #888;
            text-transform: uppercase;
            margin-top: 4px;
        }
        
        .species-list {
            margin-top: 10px;
        }
        .species-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px;
            background: rgba(255,255,255,0.03);
            border-radius: 8px;
            margin-bottom: 4px;
        }
        .species-item .name { font-size: 0.75rem; color: #fff; }
        .species-item .count { 
            font-size: 0.8rem;
            font-weight: 600;
            color: #00bcd4;
        }
        
        .tribe-list-compact {
            margin-top: 10px;
        }
        .tribe-compact {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px;
            background: rgba(255,255,255,0.03);
            border-radius: 8px;
            margin-bottom: 4px;
        }
        .tribe-compact .color-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        .tribe-compact .info { flex: 1; }
        .tribe-compact .name { font-size: 0.75rem; color: #fff; }
        .tribe-compact .members { font-size: 0.65rem; color: #888; }
        .tribe-compact .status {
            font-size: 0.6rem;
            padding: 2px 6px;
            border-radius: 10px;
        }
        .tribe-compact .status.peace { background: rgba(76, 175, 80, 0.3); color: #81c784; }
        .tribe-compact .status.war { background: rgba(244, 67, 54, 0.3); color: #e57373; }
        
        /* ===== DISASTER ALERT ===== */
        .disaster-alert {
            position: fixed;
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(244, 67, 54, 0.95);
            border: 2px solid #f44336;
            padding: 12px 24px;
            border-radius: 10px;
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 1000;
            animation: alertPulse 0.5s ease-out;
            pointer-events: auto;
        }
        .disaster-alert ion-icon { font-size: 1.3rem; }
        .disaster-alert.earthquake { background: rgba(121, 85, 72, 0.95); border-color: #795548; }
        .disaster-alert.volcano { background: rgba(255, 87, 34, 0.95); border-color: #ff5722; }
        .disaster-alert.flood { background: rgba(33, 150, 243, 0.95); border-color: #2196f3; }
        .disaster-alert.tornado { background: rgba(96, 125, 139, 0.95); border-color: #607d8b; }
        
        @keyframes alertPulse {
            0% { transform: translateX(-50%) scale(0.8); opacity: 0; }
            50% { transform: translateX(-50%) scale(1.05); }
            100% { transform: translateX(-50%) scale(1); opacity: 1; }
        }
        
        /* ===== DISASTER CONTROLS ===== */
        .disaster-controls {
            position: absolute;
            right: 15px;
            top: 60px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            pointer-events: auto;
        }
        .disaster-btn {
            width: 40px;
            height: 40px;
            background: rgba(10, 20, 30, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: #888;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.2rem;
            transition: all 0.2s;
        }
        .disaster-btn:hover {
            color: #ff5722;
            border-color: #ff5722;
            background: rgba(255, 87, 34, 0.2);
        }
        .disaster-btn.active {
            color: #ff5722;
            border-color: #ff5722;
            background: rgba(255, 87, 34, 0.3);
        }
        
        /* ===== MINIMAP ===== */
        .minimap-container {
            position: absolute;
            bottom: 100px;
            left: 15px;
            width: 180px;
            height: 120px;
            background: rgba(10, 20, 30, 0.9);
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 10px;
            overflow: hidden;
            pointer-events: auto;
        }
        .minimap-canvas {
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        .minimap-viewport {
            position: absolute;
            border: 2px solid #00bcd4;
            pointer-events: none;
            box-shadow: 0 0 10px rgba(0, 188, 212, 0.5);
        }
        .minimap-toggle {
            position: absolute;
            bottom: 225px;
            left: 15px;
            width: 40px;
            height: 40px;
            background: rgba(10, 20, 30, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: #888;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.1rem;
            transition: all 0.2s;
            pointer-events: auto;
        }
        .minimap-toggle:hover {
            color: #00bcd4;
            border-color: #00bcd4;
        }
        
        /* ===== DISASTER TARGETING MODE ===== */
        .disaster-targeting {
            cursor: crosshair !important;
        }
        .disaster-targeting::after {
            content: '';
            position: fixed;
            width: 40px;
            height: 40px;
            border: 3px solid #ff5722;
            border-radius: 50%;
            pointer-events: none;
            animation: targetPulse 1s ease-in-out infinite;
        }
        @keyframes targetPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.3); opacity: 0.5; }
        }
        
        .disaster-indicator {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(255, 87, 34, 0.9);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            pointer-events: none;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .disaster-indicator ion-icon {
            font-size: 1.2rem;
        }
        
        /* ===== POPULATION WARNING ===== */
        .population-warning {
            position: fixed;
            top: 60px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255, 193, 7, 0.95);
            color: #333;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 999;
            animation: warningPulse 2s ease-in-out infinite;
        }
        @keyframes warningPulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        /* ===== BUILDING PLACEMENT UI ===== */
        .building-cost-tooltip {
            position: fixed;
            background: rgba(10, 20, 30, 0.95);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px;
            padding: 10px;
            font-size: 0.75rem;
            pointer-events: none;
            z-index: 500;
            min-width: 120px;
        }
        .cost-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        .cost-row.insufficient {
            color: #ef5350;
        }
        .cost-row.sufficient {
            color: #81c784;
        }
    </style>
    <script src="js/sprites.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
</head>
<body>
    <div id="loader">
        <h2>GENERATING WORLD...</h2>
        <div class="pbar"><div class="pfill" id="pfill"></div></div>
    </div>
    <canvas id="gameCanvas"></canvas>
    
    <div class="game-ui">
        <div class="time-display">
            <div class="time-info">
                <span class="sun-moon" id="sunMoon">☀️</span>
                <div class="time-text">
                    <span id="timeOfDay">12:00</span>
                    <span id="dayCount">Day 1</span>
                </div>
            </div>
        </div>
        
        <div class="top-bar">
            <div class="ui-panel"><ion-icon name="people"></ion-icon> Nüfus <strong id="popCount">0</strong></div>
            <div class="ui-panel"><ion-icon name="home"></ion-icon> Kabileler <strong id="tribeCount">0</strong></div>
            <div class="ui-panel"><ion-icon name="business"></ion-icon> Yerleşimler <strong id="settlementCount">0</strong></div>
        </div>
        
        <div class="time-controls">
            <button class="time-btn" data-speed="0" title="Pause"><ion-icon name="pause"></ion-icon></button>
            <button class="time-btn active" data-speed="1" title="1x Speed">1x</button>
            <button class="time-btn" data-speed="2" title="2x Speed">2x</button>
            <button class="time-btn" data-speed="4" title="4x Speed">4x</button>
        </div>
        
        <div class="toolbar-left">
            <a href="world_selection.php" class="tool-btn" title="Back to Worlds"><ion-icon name="arrow-back-outline"></ion-icon></a>
            <div class="tool-btn" onclick="saveWorldData(true)" title="Save World"><ion-icon name="save-outline"></ion-icon></div>
            <div class="tool-btn" id="handTool" title="Pan Tool"><ion-icon name="hand-left-outline"></ion-icon></div>
            <div class="tool-btn" id="inventoryToggle" title="Entity Palette"><ion-icon name="cube-outline"></ion-icon></div>
            <div class="tool-btn" id="brainToggle" title="AI Brain - Learned Rules"><ion-icon name="bulb-outline"></ion-icon></div>
            <div class="tool-btn" id="statsToggle" title="World Statistics"><ion-icon name="stats-chart-outline"></ion-icon></div>
        </div>
        
        <!-- Disaster Controls - Right side (Click to enter targeting mode) -->
        <div class="disaster-controls">
            <div class="disaster-btn" id="disasterMeteor" onclick="enterDisasterMode('meteor')" title="Meteor - Tıkla ve haritaya hedefle">☄️</div>
            <div class="disaster-btn" id="disasterEarthquake" onclick="enterDisasterMode('earthquake')" title="Deprem - Merkez noktasını seç">🌋</div>
            <div class="disaster-btn" id="disasterTornado" onclick="enterDisasterMode('tornado')" title="Kasırga - Başlangıç noktasını seç">🌀</div>
            <div class="disaster-btn" id="disasterFlood" onclick="enterDisasterMode('flood')" title="Sel - Etkilenecek bölgeyi seç">🌊</div>
            <div class="disaster-btn" id="disasterLightning" onclick="enterDisasterMode('lightning')" title="Yıldırım Fırtınası - Fırtına merkezini seç">⚡</div>
        </div>
        
        <!-- Minimap Toggle -->
        <div class="minimap-toggle" id="minimapToggle" title="Mini Harita">
            <ion-icon name="map-outline"></ion-icon>
        </div>
        
        <!-- Minimap -->
        <div class="minimap-container" id="minimapContainer" style="display: none;">
            <canvas id="minimapCanvas" class="minimap-canvas" width="180" height="120"></canvas>
            <div class="minimap-viewport" id="minimapViewport"></div>
        </div>
        
        <!-- Disaster Targeting Indicator -->
        <div class="disaster-indicator" id="disasterIndicator" style="display: none;">
            <ion-icon name="locate-outline"></ion-icon>
            <span id="disasterTypeName">Afet</span> - Haritaya tıklayın (ESC iptal)
        </div>
        
        <!-- World Stats Panel -->
        <div class="world-stats-panel" id="worldStatsPanel">
            <div class="stats-header">
                <h3><ion-icon name="stats-chart-outline"></ion-icon> Dünya İstatistikleri</h3>
                <button class="stats-close" id="statsClose"><ion-icon name="close"></ion-icon></button>
            </div>
            <div class="stats-body">
                <div class="stats-grid">
                    <div class="stat-card primary">
                        <span class="stat-value" id="totalPopulation">0</span>
                        <span class="stat-label">Toplam Nüfus</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-value" id="totalTribes">0</span>
                        <span class="stat-label">Kabileler</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-value" id="totalSettlements">0</span>
                        <span class="stat-label">Yerleşimler</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-value" id="totalDeaths">0</span>
                        <span class="stat-label">Toplam Ölüm</span>
                    </div>
                </div>
                
                <div class="detail-section">
                    <div class="detail-section-title"><ion-icon name="paw-outline"></ion-icon> Türlere Göre</div>
                    <div class="species-list" id="speciesList"></div>
                </div>
                
                <div class="detail-section">
                    <div class="detail-section-title"><ion-icon name="flag-outline"></ion-icon> Kabileler</div>
                    <div class="tribe-list-compact" id="tribeListCompact"></div>
                </div>
            </div>
        </div>
        
        <!-- Entity Detail Panel -->
        <div class="entity-detail-panel" id="entityDetailPanel">
            <div class="entity-detail-header">
                <h3>
                    <span id="detailEntityName">Varlık</span>
                    <span class="entity-gender" id="detailEntityGender"></span>
                </h3>
                <button class="entity-detail-close" id="entityDetailClose"><ion-icon name="close"></ion-icon></button>
            </div>
            <div class="entity-detail-body" id="entityDetailBody">
                <!-- Dynamic content here -->
            </div>
        </div>
        
        <!-- AI Brain Panel - Shows learned interaction rules -->
        <div class="ai-brain-panel" id="aiBrainPanel">
            <div class="brain-header">
                <h3><ion-icon name="bulb-outline"></ion-icon> AI Beyin</h3>
                <button class="brain-close" id="brainClose"><ion-icon name="close"></ion-icon></button>
            </div>
            <div class="brain-stats">
                <div class="stat-item">
                    <span class="stat-value" id="ruleCount">0</span>
                    <span class="stat-label">Öğrenilen Kurallar</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value" id="cacheHits">0</span>
                    <span class="stat-label">Cache Kullanımı</span>
                </div>
            </div>
            <div class="brain-rules" id="brainRules">
                <div class="brain-empty">
                    <ion-icon name="sparkles-outline"></ion-icon>
                    <p>Henüz öğrenilen kural yok</p>
                    <small>Varlıklar etkileşime girdikçe AI öğrenecek</small>
                </div>
            </div>
            <div class="brain-footer">
                <button class="brain-btn" onclick="refreshBrainPanel()">
                    <ion-icon name="refresh-outline"></ion-icon> Yenile
                </button>
                <button class="brain-btn danger" onclick="clearBrainRules()">
                    <ion-icon name="trash-outline"></ion-icon> Temizle
                </button>
            </div>
        </div>
        
        <!-- Entity Inventory/Palette -->
        <div class="entity-inventory" id="entityInventory">
            <div class="inventory-header">
                <h3><ion-icon name="cube-outline"></ion-icon> Varlıklar</h3>
                <button class="inventory-close" id="inventoryClose"><ion-icon name="close"></ion-icon></button>
            </div>
            <div class="inventory-filters">
                <button class="filter-btn active" data-filter="all">Tümü</button>
                <button class="filter-btn" data-filter="creature">🐵 Canlılar</button>
                <button class="filter-btn" data-filter="event">☄️ Olaylar</button>
                <button class="filter-btn" data-filter="structure">🏠 Yapılar</button>
                <button class="filter-btn" data-filter="nature">🌲 Doğa</button>
                <button class="filter-btn" data-filter="effect">✨ Efektler</button>
            </div>
            <div class="inventory-grid" id="inventoryGrid">
                <div class="inventory-empty">
                    <ion-icon name="help-circle-outline"></ion-icon>
                    <p>Henüz varlık yok</p>
                    <small>AI komutları ile varlık oluşturun</small>
                </div>
            </div>
            <div class="inventory-footer">
                <small id="entityCount">0 varlık</small>
            </div>
        </div>
        
        <!-- Placement indicator -->
        <div class="placement-indicator" id="placementIndicator">
            <span id="placementName">Maymun</span>
            <small>Yerleştirmek için tıklayın • ESC iptal</small>
        </div>
        
        <div class="control-center">
            <div class="ai-input-wrapper" id="aiInputWrapper">
                <input type="text" class="ai-input" id="aiInput" placeholder="Dünyayı şekillendir... (örn: maymun ekle, meteor düşsün)">
                <button class="action-btn" id="aiSubmit">
                    <ion-icon name="arrow-up" id="aiIcon"></ion-icon>
                </button>
            </div>
            <div class="ai-response" id="aiResponse"></div>
        </div>
        
        <div class="audio-controls">
            <div class="volume-slider">
                <input type="range" id="volumeSlider" min="0" max="100" value="30">
            </div>
            <button class="audio-btn" id="audioBtn" title="Toggle Music">
                <ion-icon name="musical-notes-outline"></ion-icon>
            </button>
        </div>
    </div>

    <script>
// =====================================================
// DREAM VERSE - PROCEDURAL PIXEL WORLD
// =====================================================
const canvas = document.getElementById('gameCanvas');
const ctx = canvas.getContext('2d');

const MAP_W = 320;
const MAP_H = 180;
const PIXEL = 4;

// Premium color palette
const C = {
    DEEP_OCEAN: '#0a2342', OCEAN: '#1a4480', SHALLOW: '#2e6ba8',
    BEACH: '#e8d4a8', GRASS: '#4a8c50', GRASS_LIGHT: '#5ca05a',
    FOREST: '#2d5a30', FOREST_DARK: '#1e4020', JUNGLE: '#1a5028',
    DESERT: '#d4a855', SAVANNA: '#a8a040', TUNDRA: '#8a9a98',
    SNOW: '#e8f0f8', MOUNTAIN: '#6a6a7a', MOUNTAIN_PEAK: '#9a9aaa'
};

let worldMap = [], heightMap = [], moistureMap = [], tempMap = [];
let worldCanvas = null, decorations = [], clouds = [];
let terrainDirty = false;
let seed = Math.random() * 10000;

// Time system
let gameTime = 0; // 0-24 hours
let dayCount = 1;
let timeSpeed = 1; // 0 = paused, 1, 2, 4

// Camera
let camera = { x: 0, y: 0, zoom: 1, minZoom: 0.5, maxZoom: 20 };

// Animation
let animFrame = 0;
let lastTime = 0;

// =====================================================
// ENTITY SYSTEM - Dynamic Creatures, Events, Effects
// =====================================================
const ENTITY_API = 'api/entities.php';
const AI_API = 'api/ai.php';
const INTERACTION_API = 'api/interactions.php';
let entities = []; // Active entities in the world
let entityCache = {}; // Cached entity definitions
let isProcessingCommand = false;
let speciesRegistry = {}; // Species-level blueprints changed by god commands
let worldRules = []; // Persistent god rules: relations, biome laws, disasters

// =====================================================
// HELPER FUNCTIONS
// =====================================================
function clampValue(value, min, max) {
    return Math.max(min, Math.min(max, value));
}

function asArray(value) {
    if (!value) return [];
    return Array.isArray(value) ? value.filter(Boolean) : [value];
}

function uniqueArray(...lists) {
    return [...new Set(lists.flatMap(asArray))];
}

function normalizeTextKey(value) {
    return String(value || '')
        .toLowerCase()
        .replace(/\u0131/g, 'i')
        .replace(/\u0130/g, 'i')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9_]+/g, '_')
        .replace(/^_+|_+$/g, '');
}

function normalizeCommandText(value) {
    return String(value || '')
        .toLowerCase()
        .replace(/\u0131/g, 'i')
        .replace(/\u0130/g, 'i')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9_\s]+/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();
}

function clonePlain(value) {
    if (!value || typeof value !== 'object') return value;
    return JSON.parse(JSON.stringify(value));
}

function mergeBlueprint(base = {}, patch = {}) {
    const merged = { ...clonePlain(base), ...clonePlain(patch) };
    merged.stats = { ...(base.stats || {}), ...(patch.stats || {}) };
    merged.visuals = { ...(base.visuals || {}), ...(patch.visuals || {}) };
    merged.behavior = { ...(base.behavior || {}), ...(patch.behavior || {}) };
    merged.technology = { ...(base.technology || {}), ...(patch.technology || {}) };
    merged.abilities = uniqueArray(base.abilities, base.stats?.abilities, base.visuals?.abilities, patch.abilities, patch.stats?.abilities, patch.visuals?.abilities);
    merged.traits = uniqueArray(base.traits, base.visuals?.traits, patch.traits, patch.visuals?.traits);
    merged.habitat = uniqueArray(base.habitat, base.stats?.habitat, patch.habitat, patch.stats?.habitat);
    merged.components = uniqueArray(base.components, patch.components);
    merged.diet = patch.diet || patch.stats?.diet || base.diet || base.stats?.diet || merged.diet;
    merged.bodyPlan = patch.bodyPlan || patch.visuals?.bodyPlan || base.bodyPlan || base.visuals?.bodyPlan || merged.bodyPlan;
    merged.stats.abilities = merged.abilities;
    merged.stats.habitat = merged.habitat;
    if (merged.diet) merged.stats.diet = merged.diet;
    if (merged.bodyPlan) merged.visuals.bodyPlan = merged.bodyPlan;
    merged.visuals.abilities = merged.abilities;
    merged.visuals.traits = merged.traits;
    return merged;
}

function compactBlueprintDefinition(definition = {}) {
    const behavior = definition.behavior && !Array.isArray(definition.behavior) && Object.keys(definition.behavior).length > 0
        ? definition.behavior
        : { type: 'wander', speed: 1 };
    const stats = definition.stats && !Array.isArray(definition.stats) ? definition.stats : {};
    const visuals = definition.visuals && !Array.isArray(definition.visuals) ? definition.visuals : {};

    return {
        id: definition.id,
        name: definition.name || definition.id,
        category: definition.category || 'creature',
        bodyPlan: definition.bodyPlan || definition.visuals?.bodyPlan,
        habitat: uniqueArray(definition.habitat, definition.stats?.habitat),
        diet: definition.diet || definition.stats?.diet || 'omnivore',
        abilities: uniqueArray(definition.abilities, definition.stats?.abilities, definition.visuals?.abilities),
        traits: uniqueArray(definition.traits, definition.visuals?.traits),
        components: definition.components || [],
        stats,
        visuals,
        behavior,
        technology: definition.technology || null,
        blueprintVersion: definition.blueprintVersion || 1
    };
}

function registerSpeciesBlueprint(definition) {
    if (!definition?.id) return null;
    const id = normalizeEntityTarget(definition.id);
    const existing = speciesRegistry[id]?.definition || entityCache[id] || { id, name: definition.name || id, category: definition.category || 'creature' };
    const merged = compactBlueprintDefinition(mergeBlueprint(existing, { ...definition, id }));
    speciesRegistry[id] = {
        id,
        definition: merged,
        godPatches: speciesRegistry[id]?.godPatches || [],
        updatedAt: Date.now()
    };
    entityCache[id] = mergeBlueprint(entityCache[id] || {}, merged);
    return speciesRegistry[id];
}

function serializeSpeciesRegistry() {
    return clonePlain(speciesRegistry) || {};
}

function serializeWorldRules() {
    return clonePlain(worldRules) || [];
}

function loadSavedSpeciesRegistry(savedRegistry) {
    speciesRegistry = {};
    if (!savedRegistry || typeof savedRegistry !== 'object') return;

    Object.entries(savedRegistry).forEach(([id, entry]) => {
        const definition = entry?.definition || entry;
        if (!definition) return;
        registerSpeciesBlueprint({ ...definition, id: normalizeEntityTarget(id || definition.id) });
        if (entry?.godPatches && speciesRegistry[normalizeEntityTarget(id)]) {
            speciesRegistry[normalizeEntityTarget(id)].godPatches = entry.godPatches;
        }
    });
}

function loadSavedWorldRules(savedRules) {
    worldRules = Array.isArray(savedRules)
        ? savedRules.filter(rule => rule && rule.type)
        : [];
}

// Apply evolutionary trait effects to an entity
function applyEvolutionaryTrait(entity, trait) {
    switch(trait) {
        case 'enhanced_sight':
            entity.detectionRange = (entity.detectionRange || 100) * 1.5;
            break;
        case 'thick_fur':
            entity.coldResistance = (entity.coldResistance || 0) + 0.2;
            break;
        case 'fast_metabolism':
            entity.needDecayMultiplier = (entity.needDecayMultiplier || 1) * 1.3;
            entity.needRecoveryMultiplier = (entity.needRecoveryMultiplier || 1) * 1.5;
            break;
        case 'night_vision':
            entity.nightVision = true;
            break;
        case 'strong_lungs':
            entity.swimmingStamina = (entity.swimmingStamina || 10) * 2;
            break;
        case 'camouflage':
            entity.stealthBonus = (entity.stealthBonus || 0) + 0.3;
            break;
        case 'alpha_genes':
            entity.stats.strength = Math.round((entity.stats.strength || 5) * 1.2);
            entity.leadershipBonus = 0.5;
            break;
        case 'longevity':
            entity.stats.lifespan = Math.round((entity.stats.lifespan || 100) * 1.3);
            break;
        case 'quick_learner':
            entity.xpMultiplier = (entity.xpMultiplier || 1) * 1.5;
            break;
        case 'resilient':
            entity.maxHealth = Math.round((entity.maxHealth || 50) * 1.25);
            entity.health = entity.maxHealth;
            break;
    }
}

// =====================================================
// AI INTERACTION ENGINE - Dynamic Behavior System
// =====================================================
let interactionCache = {}; // Local cache for faster access
let pendingInteractions = new Map(); // Entities waiting for AI response
let interactionCooldowns = new Map(); // Prevent spam

// Query AI for entity interaction
async function queryInteraction(entity, context, actionType = 'decide') {
    const cacheKey = generateInteractionKey(entity, context, actionType);
    
    // Check local cache first
    if (interactionCache[cacheKey]) {
        return { success: true, interaction: interactionCache[cacheKey], cached: true };
    }
    
    // Check if already pending
    if (pendingInteractions.has(entity.uid)) {
        return { success: false, pending: true };
    }
    
    // Check cooldown
    const lastQuery = interactionCooldowns.get(entity.uid) || 0;
    if (Date.now() - lastQuery < 2000) {
        return { success: false, cooldown: true };
    }
    
    pendingInteractions.set(entity.uid, true);
    interactionCooldowns.set(entity.uid, Date.now());
    
    try {
        const response = await fetch(`${INTERACTION_API}?action=query`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                entity: {
                    id: entity.id,
                    uid: entity.uid,
                    state: entity.state,
                    needs: entity.needs,
                    age: entity.age,
                    isCreature: entity.isCreature,
                    position: { x: entity.x, y: entity.y }
                },
                context: context,
                action: actionType
            })
        });
        
        const data = await response.json();
        
        if (data.success && data.interaction) {
            // Store in local cache
            interactionCache[cacheKey] = data.interaction;
            
            // Log if new rule was learned
            if (!data.cached) {
                console.log(`🧠 AI learned: ${entity.id} → ${data.interaction.result?.action || 'unknown'}`);
            }
            
            return data;
        }
        
        return { success: false, error: data.error };
    } catch (error) {
        console.error('Interaction query failed:', error);
        return { success: false, error: error.message };
    } finally {
        pendingInteractions.delete(entity.uid);
    }
}

// Generate local cache key (simplified version)
function generateInteractionKey(entity, context, action) {
    const nearbyTypes = (context.nearbyEntities || [])
        .map(e => e.id)
        .sort()
        .join('_');
    
    const criticalNeeds = entity.needs ? 
        Object.entries(entity.needs)
            .filter(([k, v]) => v < 30)
            .map(([k]) => k + '_low')
            .join('_') : '';
    
    return `${entity.id}:${action}:${context.biome || 'unknown'}:${nearbyTypes}:${criticalNeeds}`;
}

// Get nearby entities for context
function getNearbyEntities(entity, range = 100) {
    return entities
        .filter(e => e !== entity && !e.dead && entity.distanceTo(e) < range)
        .map(e => ({
            id: e.id,
            uid: e.uid,
            distance: entity.distanceTo(e),
            isCreature: e.isCreature,
            state: e.state
        }))
        .slice(0, 10); // Max 10 nearby entities
}

// Build context for AI query
function buildEntityContext(entity) {
    const currentBiome = getBiomeAt(entity.x, entity.y);
    
    // Scan surroundings in 8 directions
    const directions = [
        { name: 'north', dx: 0, dy: -1 },
        { name: 'south', dx: 0, dy: 1 },
        { name: 'east', dx: 1, dy: 0 },
        { name: 'west', dx: -1, dy: 0 },
        { name: 'northeast', dx: 1, dy: -1 },
        { name: 'northwest', dx: -1, dy: -1 },
        { name: 'southeast', dx: 1, dy: 1 },
        { name: 'southwest', dx: -1, dy: 1 }
    ];
    
    // Find nearest water, forest, etc.
    let nearestWater = null;
    let nearestForest = null;
    let nearestDesert = null;
    let nearestMountain = null;
    
    // Scan at different distances (50, 100, 150, 200 pixels)
    const scanDistances = [50, 100, 150, 200];
    
    for (const dist of scanDistances) {
        for (const dir of directions) {
            const checkX = entity.x + dir.dx * dist;
            const checkY = entity.y + dir.dy * dist;
            const biome = getBiomeAt(checkX, checkY);
            
            // Water
            if (!nearestWater && (isWater(checkX, checkY) || biome === 'WATER' || biome === 'OCEAN' || biome === 'RIVER')) {
                nearestWater = { direction: dir.name, distance: dist, x: checkX, y: checkY };
            }
            
            // Forest
            if (!nearestForest && (biome === 'FOREST' || biome === 'FOREST_DARK' || biome === 'JUNGLE')) {
                nearestForest = { direction: dir.name, distance: dist, x: checkX, y: checkY };
            }
            
            // Desert
            if (!nearestDesert && biome === 'DESERT') {
                nearestDesert = { direction: dir.name, distance: dist, x: checkX, y: checkY };
            }
            
            // Mountain
            if (!nearestMountain && (biome === 'MOUNTAIN' || biome === 'MOUNTAIN_HIGH')) {
                nearestMountain = { direction: dir.name, distance: dist, x: checkX, y: checkY };
            }
        }
    }
    
    // Get biomes in each direction
    const surroundings = {};
    for (const dir of directions) {
        surroundings[dir.name] = getBiomeAt(entity.x + dir.dx * 50, entity.y + dir.dy * 50);
    }
    
    return {
        currentBiome: currentBiome,
        biome: currentBiome, // Keep for backward compatibility
        surroundings: surroundings,
        nearestWater: nearestWater,
        nearestForest: nearestForest,
        nearestDesert: nearestDesert,
        nearestMountain: nearestMountain,
        nearbyWater: !!nearestWater,
        nearbyEntities: getNearbyEntities(entity, 100),
        timeOfDay: gameTime,
        isNight: gameTime < 6 || gameTime > 20,
        dayCount: dayCount,
        worldSize: { width: MAP_W * PIXEL, height: MAP_H * PIXEL }
    };
}

// Apply AI interaction result to entity
function applyInteraction(entity, interaction) {
    if (!interaction || !interaction.result) return;
    
    const result = interaction.result;
    
    // Handle action
    switch (result.action) {
        case 'create':
        case 'spawn':
            handleSpawnAction(entity, result);
            break;
        case 'attack':
            handleAttackAction(entity, result);
            break;
        case 'move':
            handleMoveAction(entity, result);
            break;
        case 'eat':
        case 'drink':
            handleConsumeAction(entity, result);
            break;
        case 'transform':
            handleTransformAction(entity, result);
            break;
        case 'communicate':
            handleCommunicateAction(entity, result);
            break;
    }
    
    // Handle effects on self
    if (result.affects) {
        result.affects.forEach(affect => {
            if (affect.target === 'self' && entity.needs) {
                if (affect.effect === 'hunger') entity.needs.hunger += affect.value;
                if (affect.effect === 'thirst') entity.needs.thirst += affect.value;
                if (affect.effect === 'energy') entity.needs.energy += affect.value;
                if (affect.effect === 'damage') entity.takeDamage(affect.value);
            }
        });
    }
}

// Spawn new entities from AI decision
function handleSpawnAction(entity, result) {
    if (!result.spawns || result.spawns.length === 0) return;
    
    result.spawns.forEach(spawn => {
        const spawnDef = entityCache[spawn.entityId];
        if (!spawnDef) {
            // Try to create a basic definition
            spawnEntityById(spawn.entityId, entity.x + (spawn.offset?.x || 0), entity.y + (spawn.offset?.y || 0));
            return;
        }
        
        const spawnX = spawn.position === 'relative' ? 
            entity.x + (spawn.offset?.x || 0) : 
            spawn.offset?.x || entity.x;
        const spawnY = spawn.position === 'relative' ? 
            entity.y + (spawn.offset?.y || 0) : 
            spawn.offset?.y || entity.y;
        
        const newEntity = new Entity(spawnDef, spawnX, spawnY);
        entities.push(newEntity);
        console.log(`✨ ${entity.id} spawned ${spawn.entityId}!`);
    });
}

// Spawn entity by ID (helper)
async function spawnEntityById(entityId, x, y) {
    // Check cache first
    if (entityCache[entityId]) {
        const newEntity = new Entity(entityCache[entityId], x, y);
        entities.push(newEntity);
        return newEntity;
    }
    
    // Try to load from server
    try {
        const response = await fetch(`${ENTITY_API}?action=get&id=${entityId}`);
        const data = await response.json();
        
        if (data.success && data.entity) {
            entityCache[entityId] = data.entity;
            const newEntity = new Entity(data.entity, x, y);
            entities.push(newEntity);
            return newEntity;
        }
    } catch (e) {
        console.error('Failed to spawn entity:', entityId);
    }
    
    // Create basic entity definition
    const basicDef = {
        id: entityId,
        name: entityId,
        category: 'effect',
        visuals: { primaryColor: '#ff6600', size: 'small' },
        behavior: { type: 'spread', lifetime: 5000 }
    };
    
    entityCache[entityId] = basicDef;
    const newEntity = new Entity(basicDef, x, y);
    entities.push(newEntity);
    return newEntity;
}

// Handle attack action from AI
function handleAttackAction(entity, result) {
    if (!result.target) return;
    
    const target = entities.find(e => e.id === result.target && !e.dead && entity.distanceTo(e) < 50);
    if (target) {
        const damage = result.effect?.params?.amount || 10;
        target.takeDamage(damage, entity);
        entity.state = 'attacking';
    }
}

// Handle move action from AI
function handleMoveAction(entity, result) {
    if (result.target) {
        const targetEntity = entities.find(e => e.id === result.target && !e.dead);
        if (targetEntity) {
            entity.targetX = targetEntity.x;
            entity.targetY = targetEntity.y;
        }
    }
}

// Handle consume (eat/drink) action
function handleConsumeAction(entity, result) {
    if (result.action === 'eat' && entity.needs) {
        entity.needs.hunger = Math.min(100, entity.needs.hunger + (result.effect?.params?.amount || 20));
        entity.state = 'eating';
    }
    if (result.action === 'drink' && entity.needs) {
        entity.needs.thirst = Math.min(100, entity.needs.thirst + (result.effect?.params?.amount || 30));
        entity.state = 'drinking';
    }
}

// Handle transform action
function handleTransformAction(entity, result) {
    if (result.effect?.params?.newForm) {
        entity.id = result.effect.params.newForm;
        // Could trigger visual changes here
    }
}

// Handle communicate action (sound effects, alerts)
function handleCommunicateAction(entity, result) {
    console.log(`💬 ${entity.id}: ${result.description || 'makes a sound'}`);
}

// Terrain types that are water
const WATER_BIOMES = ['DEEP_OCEAN', 'OCEAN', 'SHALLOW'];

// Check if a position is on land
function isLand(worldX, worldY) {
    const mapX = Math.floor(worldX / PIXEL);
    const mapY = Math.floor(worldY / PIXEL);
    if (mapX < 0 || mapX >= MAP_W || mapY < 0 || mapY >= MAP_H) return false;
    const biome = worldMap[mapY]?.[mapX];
    return biome && !WATER_BIOMES.includes(biome);
}

// Check if a position is water
function isWater(worldX, worldY) {
    const mapX = Math.floor(worldX / PIXEL);
    const mapY = Math.floor(worldY / PIXEL);
    if (mapX < 0 || mapX >= MAP_W || mapY < 0 || mapY >= MAP_H) return false;
    const biome = worldMap[mapY]?.[mapX];
    return WATER_BIOMES.includes(biome);
}

// Get biome at position
function getBiomeAt(worldX, worldY) {
    const mapX = Math.floor(worldX / PIXEL);
    const mapY = Math.floor(worldY / PIXEL);
    return worldMap[mapY]?.[mapX] || null;
}

// Entity class for all dynamic objects
class Entity {
    constructor(definition, x, y) {
        const speciesId = normalizeEntityTarget(definition?.id);
        const registeredDefinition = speciesRegistry[speciesId]?.definition;
        if (registeredDefinition) {
            definition = mergeBlueprint(definition, registeredDefinition);
        }

        this.id = definition.id;
        this.uid = Math.random().toString(36).substr(2, 9); // Unique instance ID
        this.definition = definition;
        this.bodyPlan = definition.bodyPlan || definition.visuals?.bodyPlan || definition.visuals?.shape || 'creature';
        this.abilities = uniqueArray(definition.abilities, definition.visuals?.abilities, definition.stats?.abilities);
        this.traits = uniqueArray(definition.traits, definition.visuals?.traits, this.bodyPlan);
        this.habitat = uniqueArray(definition.habitat, definition.stats?.habitat);
        this.diet = definition.diet || definition.stats?.diet || 'omnivore';
        this.x = x;
        this.y = y;
        this.vx = 0;
        this.vy = 0;
        
        // Time & Life
        this.age = 0; // In game time (days)
        this.realAge = 0; // In milliseconds
        this.lifetime = definition.behavior?.lifetime || Infinity;
        this.dead = false;
        
        // Visual state
        this.state = 'idle';
        this.animFrame = Math.random() * 100;
        this.opacity = 1;
        this.scale = 1;
        this.rotation = 0;
        this.facingRight = Math.random() > 0.5;
        this.particles = [];
        this.statusEffects = {};
        this.abilityCooldowns = {};
        this.terrainStress = 0;
        this.terrainDamageCooldown = 0;
        this.lastSafePosition = null;
        
        // Movement
        this.targetX = null;
        this.targetY = null;
        this.speed = definition.behavior?.speed || 1;
        this.behaviorType = definition.behavior?.type || 'stationary';
        
        // Creature properties (for living things)
        this.isCreature = definition.category === 'creature';
        if (this.isCreature) {
            this.initCreature();
        }
        
        // Initialize behavior
        this.initBehavior();
    }
    
    initCreature() {
        // Gender (50/50)
        this.gender = Math.random() > 0.5 ? 'male' : 'female';
        
        // Needs (0-100, 100 = full/satisfied)
        this.needs = {
            hunger: 80 + Math.random() * 20,
            thirst: 80 + Math.random() * 20,
            energy: 80 + Math.random() * 20,
            social: 50 + Math.random() * 50,
            reproduction: Math.random() * 30
        };
        
        // AI Brain
        this.brain = {
            currentGoal: null,
            goalTarget: null,
            thinkCooldown: 0,
            memory: {
                knownWaterSources: [],
                knownFoodSources: [],
                knownSafeBiomes: {},
                knownDangerBiomes: {},
                knownHazards: [],
                knownEntities: [],
                home: null,
                learnedSkills: [] // Skills learned over time
            },
            personality: {
                aggression: Math.random(),
                social: Math.random(),
                curiosity: Math.random(),
                courage: Math.random()
            }
        };
        
        // Relationships
        this.relationships = {}; // uid -> {type: 'family'|'friend'|'enemy', value: 0-100}
        this.tribe = null;
        this.mate = null;
        this.mateCooldown = 0; // Cooldown before can mate again
        this.children = [];
        this.parents = [];
        
        // Stats based on entity type
        this.stats = this.getTypeStats();
        this.abilities = uniqueArray(this.abilities, this.stats.abilities);
        this.habitat = uniqueArray(this.habitat, this.stats.habitat);
        this.diet = this.stats.diet || this.diet;
        if (this.habitat.length === 0) {
            this.habitat = this.stats.aquatic ? ['water'] : ['land'];
        }
        
        // =====================================================
        // TECHNOLOGY & TOOLS SYSTEM (for intelligent creatures)
        // =====================================================
        this.technology = {
            level: 0, // 0=primitive, 1=stone_age, 2=bronze_age, 3=iron_age, etc.
            experience: 0, // XP for leveling up
            tools: [], // Current tools: ['stone_axe', 'spear', 'bow', etc.]
            inventedTools: [], // Tools this creature has invented
            canUseFire: false,
            canBuild: false
        };
        
        // Available tools based on tech level
        this.availableTools = {
            0: [], // Primitive - no tools
            1: ['stone_axe', 'wooden_spear', 'club'], // Stone Age
            2: ['bronze_axe', 'bronze_spear', 'bow', 'shield'], // Bronze Age
            3: ['iron_sword', 'iron_axe', 'crossbow', 'armor'], // Iron Age
            4: ['steel_sword', 'plate_armor', 'catapult'] // Advanced
        };
        
        // Combat bonuses from tools
        this.toolBonuses = {
            'stone_axe': { strength: 2, gathering: 3 },
            'wooden_spear': { strength: 3, range: 2 },
            'club': { strength: 2 },
            'bronze_axe': { strength: 4, gathering: 5 },
            'bronze_spear': { strength: 5, range: 3 },
            'bow': { strength: 4, range: 10 },
            'shield': { defense: 5 },
            'iron_sword': { strength: 8 },
            'iron_axe': { strength: 7, gathering: 8 },
            'crossbow': { strength: 7, range: 15 },
            'armor': { defense: 8 },
            'steel_sword': { strength: 12 },
            'plate_armor': { defense: 15 }
        };
        
        // Intelligence-based technology init
        if (this.stats.intelligence >= 8) {
            // Highly intelligent - starts with basic tools
            this.technology.level = 1;
            this.technology.tools = ['stone_axe', 'wooden_spear'];
            this.technology.canUseFire = true;
        } else if (this.stats.intelligence >= 6) {
            // Moderately intelligent - can learn
            this.technology.level = 0;
            this.technology.experience = 50;
        }
    }
    
    // Technology advancement for intelligent creatures
    advanceTechnology() {
        if (this.stats.intelligence < 5) return; // Too dumb to advance
        
        // Gain experience over time (based on intelligence)
        const xpGain = this.stats.intelligence * 0.1;
        this.technology.experience += xpGain;
        
        // Check for level up
        const xpNeeded = (this.technology.level + 1) * 100;
        if (this.technology.experience >= xpNeeded) {
            this.technology.level++;
            this.technology.experience = 0;
            
            // Learn new tools
            const newTools = this.availableTools[this.technology.level] || [];
            newTools.forEach(tool => {
                if (!this.technology.tools.includes(tool)) {
                    this.technology.tools.push(tool);
                    this.technology.inventedTools.push(tool);
                    console.log(`🔧 ${this.id} invented ${tool}!`);
                }
            });
            
            // Unlock abilities
            if (this.technology.level >= 1) this.technology.canUseFire = true;
            if (this.technology.level >= 2) this.technology.canBuild = true;
            
            console.log(`🎓 ${this.id} advanced to tech level ${this.technology.level}!`);
        }
    }
    
    // Get total combat strength (base + tools)
    getCombatStrength() {
        let total = this.stats.strength || 3;
        
        this.technology.tools.forEach(tool => {
            const bonus = this.toolBonuses[tool];
            if (bonus?.strength) total += bonus.strength;
        });
        
        return total;
    }
    
    // Get defense (from armor/shields)
    getDefense() {
        let total = 0;
        
        this.technology.tools.forEach(tool => {
            const bonus = this.toolBonuses[tool];
            if (bonus?.defense) total += bonus.defense;
        });
        
        return total;
    }
    
    getTypeStats() {
        const typeStats = {
            human: { health: 100, lifespan: 70, matureAge: 18, intelligence: 10, strength: 5, speed: 1, diet: 'omnivore', habitat: ['land'] },
            monkey: { health: 60, lifespan: 30, matureAge: 5, intelligence: 6, strength: 3, speed: 1.5, diet: 'omnivore', habitat: ['land'] },
            wolf: { health: 90, lifespan: 15, matureAge: 2, intelligence: 5, strength: 7, speed: 2, diet: 'carnivore', habitat: ['land'] },
            lion: { health: 110, lifespan: 15, matureAge: 3, intelligence: 5, strength: 9, speed: 2.5, diet: 'carnivore', habitat: ['land'] },
            bird: { health: 30, lifespan: 10, matureAge: 1, intelligence: 3, strength: 1, speed: 3, flying: true, diet: 'omnivore', habitat: ['air', 'land'] },
            fish: { health: 30, lifespan: 5, matureAge: 1, intelligence: 2, strength: 2, speed: 2, aquatic: true, diet: 'omnivore', habitat: ['water'] },
            cow: { health: 80, lifespan: 20, matureAge: 2, intelligence: 3, strength: 6, speed: 0.8, diet: 'herbivore', habitat: ['land'] },
            chicken: { health: 25, lifespan: 8, matureAge: 1, intelligence: 2, strength: 1, speed: 1, diet: 'omnivore', habitat: ['land'] },
            sheep: { health: 45, lifespan: 20, matureAge: 2, intelligence: 3, strength: 2, speed: 0.8, diet: 'herbivore', habitat: ['land'] },
            rabbit: { health: 25, lifespan: 8, matureAge: 1, intelligence: 2, strength: 1, speed: 1.8, diet: 'herbivore', habitat: ['land'] },
            deer: { health: 55, lifespan: 18, matureAge: 2, intelligence: 3, strength: 3, speed: 2, diet: 'herbivore', habitat: ['land'] },
            bear: { health: 130, lifespan: 25, matureAge: 4, intelligence: 4, strength: 9, speed: 1.3, diet: 'omnivore', habitat: ['land'] },
            elephant: { health: 180, lifespan: 60, matureAge: 10, intelligence: 6, strength: 10, speed: 0.8, diet: 'herbivore', habitat: ['land'] },
            snake: { health: 40, lifespan: 15, matureAge: 2, intelligence: 3, strength: 3, speed: 1.2, diet: 'carnivore', habitat: ['land'], abilities: ['venom_bite'] },
            dragon: { health: 180, lifespan: 500, matureAge: 50, intelligence: 9, strength: 10, speed: 2, flying: true, diet: 'carnivore', habitat: ['air', 'land'], abilities: ['flight', 'fire_breath'] }
        };
        
        // Get base stats from type or default
        const baseStats = typeStats[this.id] || {
            health: 60,
            lifespan: 20,
            matureAge: 2,
            intelligence: 3,
            strength: 3,
            speed: 1,
            diet: this.diet || 'omnivore',
            habitat: this.habitat.length ? this.habitat : ['land'],
            abilities: this.abilities
        };
        
        const aiStats = this.definition.stats || {};
        const merged = { ...baseStats, ...aiStats };
        merged.abilities = uniqueArray(baseStats.abilities, aiStats.abilities, this.abilities);
        merged.habitat = uniqueArray(baseStats.habitat, aiStats.habitat, this.habitat);
        merged.diet = aiStats.diet || this.diet || baseStats.diet || 'omnivore';
        merged.flying = !!(merged.flying || merged.abilities.includes('flight') || merged.habitat.includes('air'));
        merged.aquatic = !!(merged.aquatic || merged.habitat.includes('water'));
        merged.amphibious = !!(merged.amphibious || (merged.habitat.includes('water') && merged.habitat.includes('land')));
        
        return merged;
    }
    
    // Get predator/prey relationships
    getFoodChain() {
        const foodChain = {
            // Predators and their prey
            wolf: { prey: ['chicken', 'cow', 'monkey'], predators: ['dragon'] },
            lion: { prey: ['chicken', 'cow', 'monkey', 'human'], predators: ['dragon'] },
            dragon: { prey: ['human', 'cow', 'wolf', 'lion', 'monkey'], predators: [] },
            human: { prey: ['chicken', 'cow', 'fish'], predators: ['wolf', 'lion', 'dragon'] },
            monkey: { prey: [], predators: ['wolf', 'lion', 'dragon'] },
            cow: { prey: [], predators: ['wolf', 'lion', 'human', 'dragon'] },
            chicken: { prey: [], predators: ['wolf', 'lion', 'human', 'dragon'] },
            bird: { prey: [], predators: ['dragon'] },
            fish: { prey: [], predators: ['human', 'bird'] }
        };

        let chain = foodChain[this.id]
            ? { prey: [...foodChain[this.id].prey], predators: [...foodChain[this.id].predators] }
            : null;

        if (this.stats?.prey || this.stats?.predators) {
            chain = {
                prey: asArray(this.stats.prey),
                predators: asArray(this.stats.predators)
            };
        }

        if (!chain && this.diet === 'carnivore') {
            chain = { prey: ['chicken', 'cow', 'sheep', 'rabbit', 'deer', 'fish'], predators: ['dragon'] };
        }

        if (!chain && this.diet === 'herbivore') {
            chain = { prey: [], predators: ['wolf', 'lion', 'bear', 'dragon'] };
        }

        chain = chain || { prey: [], predators: [] };

        worldRules.forEach(rule => {
            const type = normalizeTextKey(rule.type);
            const source = normalizeEntityTarget(rule.source || rule.from || rule.entity);
            const target = normalizeEntityTarget(rule.target || rule.to || rule.object);
            if (!source || !target) return;

            if (entityMatchesSpecies(this, source)) {
                if (['hostile_to', 'predator_of', 'hunts'].includes(type)) {
                    chain.prey = uniqueArray(chain.prey, target);
                }
                if (type === 'prey_for') {
                    chain.predators = uniqueArray(chain.predators, target);
                }
            }

            if (entityMatchesSpecies(this, target) && ['hostile_to', 'predator_of', 'hunts'].includes(type)) {
                chain.predators = uniqueArray(chain.predators, source);
            }
        });

        return {
            prey: uniqueArray(chain.prey),
            predators: uniqueArray(chain.predators)
        };
    }

    getPreferredBiomeRules() {
        return worldRules.filter(rule => {
            const type = normalizeTextKey(rule.type);
            return ['preferred_biome', 'safe_biome'].includes(type) && entityMatchesSpecies(this, rule.source || rule.entity || rule.target);
        });
    }

    getForbiddenBiomeRules() {
        return worldRules.filter(rule => {
            const type = normalizeTextKey(rule.type);
            return ['forbidden_biome', 'avoid_biome'].includes(type) && entityMatchesSpecies(this, rule.source || rule.entity || rule.target);
        });
    }

    rememberRuleBiomes() {
        if (!this.brain?.memory) return;

        this.getPreferredBiomeRules().forEach(rule => {
            asArray(rule.biomes || rule.biome).forEach(biome => {
                const key = normalizeBiomeName(biome);
                this.brain.memory.knownSafeBiomes[key] = (this.brain.memory.knownSafeBiomes[key] || 0) + 1;
            });
        });

        this.getForbiddenBiomeRules().forEach(rule => {
            asArray(rule.biomes || rule.biome).forEach(biome => {
                const key = normalizeBiomeName(biome);
                this.brain.memory.knownDangerBiomes[key] = (this.brain.memory.knownDangerBiomes[key] || 0) + 1;
            });
        });
    }

    isBiomeForbiddenByGod(biome) {
        if (!biome) return false;
        return this.getForbiddenBiomeRules().some(rule => {
            const biomes = asArray(rule.biomes || rule.biome).map(normalizeBiomeName);
            return biomes.includes(biome);
        });
    }

    isBiomePreferredByGod(biome) {
        if (!biome) return false;
        return this.getPreferredBiomeRules().some(rule => {
            const biomes = asArray(rule.biomes || rule.biome).map(normalizeBiomeName);
            return biomes.includes(biome);
        });
    }

    getWorldRuleWeight(typeName) {
        return worldRules.reduce((total, rule) => {
            const type = normalizeTextKey(rule.type);
            if (type !== typeName || !entityMatchesSpecies(this, rule.source || rule.entity || rule.target)) return total;
            return total + (Number(rule.strength) || 1);
        }, 0);
    }

    // Check if this entity is a predator of another
    isPredatorOf(other) {
        const chain = this.getFoodChain();
        return chain.prey.includes(other.id);
    }

    // Check if this entity is prey for another
    isPreyOf(other) {
        const chain = this.getFoodChain();
        return chain.predators.includes(other.id);
    }

    getRuleAdjustedAggression() {
        return clampValue(this.brain?.personality?.aggression || 0, 0, 1) + this.getWorldRuleWeight('aggressive') * 0.15;
    }

    getRuleAdjustedCuriosity() {
        return clampValue(this.brain?.personality?.curiosity || 0, 0, 1) + this.getWorldRuleWeight('curious') * 0.15;
    }

    getRuleAdjustedSocial() {
        return clampValue(this.brain?.personality?.social || 0, 0, 1) + this.getWorldRuleWeight('social') * 0.15;
    }

    // Health system
    initHealth() {
        this.maxHealth = this.stats?.health || (50 + (this.stats?.strength || 3) * 10);
        this.health = this.maxHealth;
    }

    takeDamage(amount, attacker) {
        if (this.dead) return;
        
        this.health -= amount;
        
        // Flash red effect
        this.damageFlash = 10;
        
        if (this.health <= 0) {
            this.die('killed');
            
            // Attacker gets food
            if (attacker && attacker.isCreature) {
                attacker.needs.hunger = Math.min(100, attacker.needs.hunger + 30);
                console.log(`${attacker.id} killed and ate ${this.id}`);
            }
        } else {
            // Flee from attacker
            if (attacker && this.brain) {
                this.brain.currentGoal = 'flee';
                this.brain.goalTarget = attacker;
            }
        }
    }
    
    // Attack another entity
    attack(target) {
        if (!target || target.dead || this.dead) return;
        
        // Calculate damage with tool bonuses
        const baseStrength = this.getCombatStrength ? this.getCombatStrength() : (this.stats?.strength || 3);
        const targetDefense = target.getDefense ? target.getDefense() : 0;
        
        let damage = Math.floor(5 + baseStrength * 2 + Math.random() * 5);
        damage = Math.max(1, damage - targetDefense); // Minimum 1 damage
        
        target.takeDamage(damage, this);
        
        this.state = 'attacking';
        
        // Show weapon used
        if (this.technology?.tools?.length > 0) {
            const weapon = this.technology.tools.find(t => 
                this.toolBonuses?.[t]?.strength
            );
            if (weapon) {
                console.log(`⚔️ ${this.id} attacks with ${weapon}! (${damage} damage)`);
            }
        }
        
        // Reduce energy for attacking
        this.needs.energy -= 2;
        
        // Gain combat experience
        if (this.technology) {
            this.technology.experience += 1;
        }
    }
    
    // Gather resources (for humans)
    gatherResource(resourceType) {
        if (!this.tribe) return;
        
        const tribe = getTribe(this.tribe);
        if (!tribe) return;
        
        const amount = 1 + Math.floor(Math.random() * 2);
        
        switch(resourceType) {
            case 'wood':
                tribe.resources.wood += amount;
                break;
            case 'stone':
                tribe.resources.stone += amount;
                break;
            case 'food':
                tribe.resources.food += amount;
                break;
        }
        
        this.needs.energy -= 5;
    }
    
    initBehavior() {
        if (this.behaviorType === 'projectile') {
            this.y = -50;
            this.vy = this.speed * 3;
        }
        
        // Initialize health for creatures
        if (this.isCreature) {
            this.initHealth();
        }
    }
    
    // Main update function
    update(dt) {
        // PAUSE CHECK - Don't update if game is paused
        if (timeSpeed === 0) {
            return true;
        }
        
        // Apply time speed multiplier
        const adjustedDt = dt * timeSpeed;
        
        this.realAge += adjustedDt;
        this.animFrame += adjustedDt * 0.01;
        
        // Check lifetime (for events/effects)
        if (this.realAge > this.lifetime) {
            this.opacity -= adjustedDt * 0.002;
            if (this.opacity <= 0) return false;
        }
        
        // Update based on entity type
        if (this.isCreature) {
            this.updateCreature(adjustedDt);
        } else {
            this.updateNonCreature(adjustedDt);
        }
        
        // Update particles
        this.updateParticles(adjustedDt);
        
        return !this.dead;
    }
    
    updateCreature(dt) {
        // Age in days (1 real second = 1 game hour at 1x speed)
        this.age += dt / (1000 * 24);
        
        // Check death from old age
        if (this.age > this.stats.lifespan) {
            this.die('old_age');
            return;
        }
        
        // Decrease needs over time
        const needDecay = dt * 0.0001;
        this.needs.hunger -= needDecay * 1.5;
        this.needs.thirst -= needDecay * 2;
        this.needs.energy -= needDecay * 0.5;
        
        // Increase reproduction urge for mature creatures
        if (this.age > this.stats.matureAge && !this.mate) {
            this.needs.reproduction += needDecay * 0.5;
        }
        
        // Clamp needs
        for (let need in this.needs) {
            this.needs[need] = Math.max(0, Math.min(100, this.needs[need]));
        }

        this.observeWorld(dt);
        this.handleTerrainMismatch(dt);
        applyWorldRulesToEntity(this, dt);
        
        // SURVIVAL MECHANISM - No death from hunger/thirst!
        // Instead, automatically find food/water when critical
        if (this.needs.hunger <= 10 || this.needs.thirst <= 10) {
            this.emergencySurvival();
        }

        this.updateStatusEffects(dt);
        this.updateAbilities(dt);
        
        // Update mate cooldown
        if (this.mateCooldown > 0) {
            this.mateCooldown -= dt;
        }
        
        // TECHNOLOGY ADVANCEMENT - intelligent creatures develop over time
        if (this.technology && this.stats.intelligence >= 5) {
            this.advanceTechnology();
        }
        
        // AI Think
        this.think(dt);
        
        // Execute current goal
        this.executeGoal(dt);
    }

    updateStatusEffects(dt) {
        if (this.statusEffects.poisoned) {
            const poison = this.statusEffects.poisoned;
            poison.time -= dt;
            poison.tick = (poison.tick || 0) - dt;
            if (poison.tick <= 0) {
                poison.tick = 1000;
                this.takeDamage(poison.power || 2);
            }
            if (poison.time <= 0) delete this.statusEffects.poisoned;
        }

        if (this.statusEffects.slowed) {
            this.statusEffects.slowed.time -= dt;
            if (this.statusEffects.slowed.time <= 0) delete this.statusEffects.slowed;
        }
    }

    updateAbilities(dt) {
        if (!this.abilities?.length) return;

        Object.keys(this.abilityCooldowns).forEach(key => {
            this.abilityCooldowns[key] = Math.max(0, this.abilityCooldowns[key] - dt);
        });

        if (this.abilities.includes('immortal') && this.health < this.maxHealth) {
            this.health = Math.min(this.maxHealth, this.health + dt * 0.005);
        }

        if (this.abilities.includes('heal_aura') && this.canUseAbility('heal_aura')) {
            const ally = entities.find(e =>
                e !== this &&
                e.isCreature &&
                !e.dead &&
                e.id === this.id &&
                e.health < e.maxHealth &&
                this.distanceTo(e) < 55
            );
            const healTarget = ally || (this.health < this.maxHealth * 0.75 ? this : null);
            if (healTarget) {
                healTarget.health = Math.min(healTarget.maxHealth, healTarget.health + 18);
                healTarget.statusEffects.healed = { time: 1000 };
                this.spawnInlineEffect('heal_sparkle', healTarget.x, healTarget.y, '#7CFFB2', 900);
                this.setAbilityCooldown('heal_aura', 4500);
            }
        }

        const target = this.findAbilityTarget(90);
        if (!target) return;

        if (this.abilities.includes('fire_breath') && this.canUseAbility('fire_breath')) {
            this.performAbility('fire_breath', target);
        } else if (this.abilities.includes('lightning_call') && this.canUseAbility('lightning_call')) {
            this.performAbility('lightning_call', target);
        } else if (this.abilities.includes('frost_aura') && this.canUseAbility('frost_aura')) {
            this.performAbility('frost_aura', target);
        } else if (this.abilities.includes('venom_bite') && this.canUseAbility('venom_bite') && this.distanceTo(target) < 22) {
            this.performAbility('venom_bite', target);
        }
    }

    canUseAbility(name) {
        return !this.abilityCooldowns[name] || this.abilityCooldowns[name] <= 0;
    }

    setAbilityCooldown(name, ms) {
        this.abilityCooldowns[name] = ms;
    }

    findAbilityTarget(range) {
        const nearby = entities.filter(e =>
            e !== this &&
            e.isCreature &&
            !e.dead &&
            this.distanceTo(e) < range
        );
        if (nearby.length === 0) return null;

        const chain = this.getFoodChain();
        const predator = nearby.find(e => chain.predators.includes(e.id) || e.isPredatorOf?.(this));
        if (predator) return predator;

        if (this.needs.hunger < 75) {
            const prey = nearby.find(e => chain.prey.includes(e.id) || this.isPredatorOf(e));
            if (prey) return prey;
        }

        if (this.getRuleAdjustedAggression() > 0.82) {
            return nearby.find(e => e.id !== this.id) || null;
        }

        return null;
    }

    performAbility(name, target) {
        if (!target || target.dead) return;

        const strength = this.stats?.strength || 3;

        if (name === 'fire_breath') {
            target.takeDamage(10 + strength, this);
            target.burning = true;
            this.spawnInlineEffect('fire', target.x, target.y, '#ff4500', 4500, ['fire', 'smoke']);
            this.state = 'attacking';
            this.setAbilityCooldown(name, 5000);
        }

        if (name === 'venom_bite') {
            target.takeDamage(4 + Math.floor(strength / 2), this);
            target.statusEffects.poisoned = { time: 6000, tick: 1000, power: 2 + Math.floor(strength / 4) };
            this.state = 'attacking';
            this.setAbilityCooldown(name, 4500);
        }

        if (name === 'frost_aura') {
            target.statusEffects.slowed = { time: 5000, factor: 0.55 };
            target.takeDamage(5 + Math.floor(strength / 2), this);
            this.spawnInlineEffect('frost', target.x, target.y, '#9ee8ff', 1800, ['sparkle']);
            this.setAbilityCooldown(name, 6000);
        }

        if (name === 'lightning_call') {
            target.takeDamage(18 + strength, this);
            this.spawnInlineEffect('lightning', target.x, target.y, '#ffff66', 700);
            camera.shakeAmount = Math.max(camera.shakeAmount || 0, 6);
            this.setAbilityCooldown(name, 8000);
        }
    }

    spawnInlineEffect(id, x, y, color, lifetime = 1200, particles = []) {
        const effectDef = {
            id,
            name: id,
            category: 'effect',
            behavior: { type: 'stationary', lifetime },
            visuals: {
                primaryColor: color,
                secondaryColor: color,
                accentColor: '#ffffff',
                size: 'small',
                shape: 'circle',
                glow: true,
                glowColor: color,
                particles
            }
        };
        entities.push(new Entity(effectDef, x, y));
    }

    observeWorld(dt) {
        const biome = getBiomeAt(this.x, this.y);
        if (!biome || !this.brain?.memory) return;

        this.currentBiome = biome;
        const memory = this.brain.memory;

        if (this.canOccupy(this.x, this.y)) {
            this.lastSafePosition = { x: this.x, y: this.y, biome };
            memory.knownSafeBiomes[biome] = (memory.knownSafeBiomes[biome] || 0) + 1;
        } else {
            memory.knownDangerBiomes[biome] = (memory.knownDangerBiomes[biome] || 0) + 1;
        }

        if (isWater(this.x + 16, this.y) || isWater(this.x - 16, this.y) ||
            isWater(this.x, this.y + 16) || isWater(this.x, this.y - 16)) {
            this.rememberPosition(memory.knownWaterSources, { x: this.x, y: this.y, biome }, 12);
        }

        if (this.getFoodBiomes().includes(biome)) {
            this.rememberPosition(memory.knownFoodSources, { x: this.x, y: this.y, biome }, 12);
        }
    }

    rememberPosition(list, pos, maxItems = 10) {
        if (!Array.isArray(list)) return;
        const exists = list.some(p => Math.hypot((p.x || 0) - pos.x, (p.y || 0) - pos.y) < 32);
        if (!exists) {
            list.unshift({ ...pos, day: dayCount });
            if (list.length > maxItems) list.pop();
        }
    }

    handleTerrainMismatch(dt) {
        if (this.canOccupy(this.x, this.y)) {
            this.terrainStress = Math.max(0, this.terrainStress - dt);
            return;
        }

        this.terrainStress += dt;
        this.terrainDamageCooldown -= dt;
        this.state = this.stats?.aquatic ? 'stranded' : 'swimming';
        this.needs.energy = Math.max(0, this.needs.energy - dt * 0.002);

        const biome = getBiomeAt(this.x, this.y);
        const reason = this.getTerrainMismatchReason(biome);
        if (this.brain) {
            this.brain.currentGoal = 'escape_terrain';
            this.brain.goalTarget = null;
        }

        if (!this.targetX || !this.targetY || !this.canOccupy(this.targetX, this.targetY)) {
            const safe = this.findNearestValidPosition(420) || this.lastSafePosition;
            if (safe) {
                this.targetX = safe.x;
                this.targetY = safe.y;
            }
        }

        if (this.terrainStress > 1500 && this.terrainDamageCooldown <= 0) {
            const damage = reason === 'drowning' ? 3 : 2;
            this.takeDamage(damage);
            this.terrainDamageCooldown = 1200;
        }
    }

    getTerrainMismatchReason(biome) {
        if (WATER_BIOMES.includes(biome) && !this.stats?.aquatic && !this.stats?.amphibious && !this.stats?.flying) {
            return 'drowning';
        }
        if (!WATER_BIOMES.includes(biome) && this.stats?.aquatic && !this.stats?.amphibious) {
            return 'beached';
        }
        return 'unsafe';
    }
    
    // Emergency survival - auto-find food/water when critical
    emergencySurvival() {
        const context = buildEntityContext(this);
        
        // Critical thirst - teleport to water if available
        if (this.needs.thirst <= 10 && context.nearestWater) {
            // Move towards water
            this.x = context.nearestWater.x;
            this.y = context.nearestWater.y;
            this.needs.thirst = Math.min(100, this.needs.thirst + 30);
            console.log(`💧 ${this.id} found water to survive!`);
        } else if (this.needs.thirst <= 5) {
            // No water nearby - just restore thirst (survival mode)
            this.needs.thirst = 20;
        }
        
        // Critical hunger - find food
        if (this.needs.hunger <= 10) {
            // Check for nearby food sources (trees in forest = fruit)
            if (context.nearestForest) {
                this.x = context.nearestForest.x;
                this.y = context.nearestForest.y;
                this.needs.hunger = Math.min(100, this.needs.hunger + 25);
                console.log(`🍎 ${this.id} found food in forest!`);
            } else if (this.needs.hunger <= 5) {
                // No food nearby - just restore hunger (survival mode)
                this.needs.hunger = 20;
            }
        }
    }
    
    think(dt) {
        this.brain.thinkCooldown -= dt;
        if (this.brain.thinkCooldown > 0) return;
        
        // Think every 500-1500ms
        this.brain.thinkCooldown = 500 + Math.random() * 1000;
        
        // PASSIVE NEED FULFILLMENT - Auto eat/drink when in right biome
        this.handlePassiveNeeds();

        if (!this.canOccupy(this.x, this.y)) {
            this.brain.currentGoal = 'escape_terrain';
            this.brain.goalTarget = null;
            return;
        }
        
        // Check if this is a known entity type with predefined behaviors
        const knownTypes = ['human', 'monkey', 'wolf', 'lion', 'bird', 'fish', 'cow', 'chicken', 'dragon'];
        const isKnownType = knownTypes.includes(this.id);
        
        // For UNKNOWN entity types, use AI to decide behavior
        if (!isKnownType && Math.random() < 0.1) { // 10% chance to query AI
            this.queryAIBehavior();
            return;
        }
        
        // Determine priority
        let priority = null;
        let urgency = 0;
        
        // DANGER CHECK - Look for predators nearby
        const nearbyPredator = this.findNearbyPredator(100);
        if (nearbyPredator) {
            priority = 'flee';
            urgency = 100;
            this.brain.goalTarget = nearbyPredator;
        }
        // HUNTING - If hungry and has prey types
        else if (this.needs.hunger < 50 && this.getFoodChain().prey.length > 0) {
            const nearbyPrey = this.findNearbyPrey(150);
            if (nearbyPrey) {
                priority = 'hunt';
                urgency = 90 - this.needs.hunger;
                this.brain.goalTarget = nearbyPrey;
            }
        }
        
        // Standard needs if no danger/hunting
        if (!priority) {
            if (this.needs.thirst < 30) {
                priority = 'find_water';
                urgency = 100 - this.needs.thirst;
            } else if (this.needs.hunger < 30) {
                priority = 'find_food';
                urgency = 100 - this.needs.hunger;
            } else if (this.needs.energy < 20) {
                priority = 'rest';
                urgency = 100 - this.needs.energy;
            } else if (this.needs.reproduction > 70 && this.age > this.stats.matureAge) {
                priority = 'find_mate';
                urgency = this.needs.reproduction;
            } else if (this.needs.social < 30 && this.getRuleAdjustedSocial() > 0.5) {
                priority = 'socialize';
                urgency = 100 - this.needs.social;
            } else if (this.tribe && (this.id === 'human' || this.stats.intelligence >= 6 || this.technology?.canBuild)) {
                // Intelligent tribe members gather resources for their community
                if (Math.random() < 0.3) {
                    priority = 'gather';
                    urgency = 20;
                } else {
                    priority = 'wander';
                    urgency = 10;
                }
            } else {
                // Default behavior based on personality
                if (Math.random() < this.getRuleAdjustedCuriosity()) {
                    priority = 'explore';
                } else {
                    priority = 'wander';
                }
                urgency = 10;
            }
        }
        
        // Set goal if priority is higher than current
        if (!this.brain.currentGoal || urgency > 30) {
            this.brain.currentGoal = priority;
            if (priority !== 'flee' && priority !== 'hunt') {
                this.brain.goalTarget = null;
            }
            this.targetX = null;
            this.targetY = null;
        }
    }
    
    // Passive need fulfillment - auto eat/drink when in appropriate biome
    handlePassiveNeeds() {
        const biome = getBiomeAt(this.x, this.y);
        
        // Auto-drink when near water
        const nearWater = isWater(this.x + 10, this.y) || isWater(this.x - 10, this.y) ||
                          isWater(this.x, this.y + 10) || isWater(this.x, this.y - 10);
        if (nearWater && this.needs.thirst < 80) {
            this.needs.thirst = Math.min(100, this.needs.thirst + 0.5);
        }
        
        // Auto-eat when in appropriate biome
        const foodBiomes = this.getFoodBiomes();
        if (foodBiomes.includes(biome) && this.needs.hunger < 80) {
            const daylightBonus = this.diet === 'photosynthesis' && gameTime >= 7 && gameTime < 18 ? 2 : 1;
            this.needs.hunger = Math.min(100, this.needs.hunger + 0.2 * daylightBonus);
        }
    }

    getFoodBiomes() {
        if (this.diet === 'carnivore') return [];
        if (this.diet === 'photosynthesis') return ['FOREST', 'GRASS', 'JUNGLE', 'GRASS_LIGHT', 'SAVANNA'];
        if (this.diet === 'herbivore') return ['FOREST', 'GRASS', 'JUNGLE', 'GRASS_LIGHT', 'SAVANNA'];
        if (this.stats?.aquatic && !this.stats?.amphibious) return ['DEEP_OCEAN', 'OCEAN', 'SHALLOW'];
        return ['FOREST', 'GRASS', 'JUNGLE', 'GRASS_LIGHT', 'SAVANNA', 'BEACH'];
    }
    
    // Query AI for behavior decision (for unknown entity types)
    async queryAIBehavior() {
        const context = buildEntityContext(this);
        const result = await queryInteraction(this, context, 'decide');
        
        if (result.success && result.interaction) {
            applyInteraction(this, result.interaction);
        }
    }
    
    // Find nearby predator
    findNearbyPredator(range) {
        const chain = this.getFoodChain();
        if (chain.predators.length === 0) return null;
        
        return entities.find(e => 
            e !== this &&
            e.isCreature &&
            !e.dead &&
            chain.predators.includes(e.id) &&
            this.distanceTo(e) < range
        );
    }
    
    // Find nearby prey
    findNearbyPrey(range) {
        const chain = this.getFoodChain();
        if (chain.prey.length === 0) return null;
        
        return entities.find(e => 
            e !== this &&
            e.isCreature &&
            !e.dead &&
            chain.prey.includes(e.id) &&
            this.distanceTo(e) < range
        );
    }
    
    executeGoal(dt) {
        const goal = this.brain.currentGoal;
        
        switch (goal) {
            case 'escape_terrain':
                this.goalEscapeTerrain(dt);
                break;
            case 'find_water':
                this.goalFindWater(dt);
                break;
            case 'find_food':
                this.goalFindFood(dt);
                break;
            case 'find_mate':
                this.goalFindMate(dt);
                break;
            case 'rest':
                this.goalRest(dt);
                break;
            case 'socialize':
                this.goalSocialize(dt);
                break;
            case 'hunt':
                this.goalHunt(dt);
                break;
            case 'flee':
                this.goalFlee(dt);
                break;
            case 'gather':
                this.goalGather(dt);
                break;
            case 'explore':
            case 'wander':
            default:
                this.goalWander(dt);
        }
    }
    
    goalFindWater(dt) {
        // Look for water nearby
        if (!this.targetX || !this.targetY) {
            const waterPos = this.findNearestBiome(WATER_BIOMES, 200);
            if (waterPos) {
                // Go to edge of water, not into it
                const drinkPos = this.stats?.aquatic ? waterPos : (this.findNearestValidAdjacentTo(waterPos.x, waterPos.y, 48) || waterPos);
                this.targetX = drinkPos.x;
                this.targetY = drinkPos.y;
            } else {
                // Wander while looking
                this.pickValidTarget(100);
            }
        }
        
        // Move towards target
        if (this.moveToTarget(dt)) {
            // Reached water, drink
            if (isWater(this.x + 10, this.y) || isWater(this.x - 10, this.y) ||
                isWater(this.x, this.y + 10) || isWater(this.x, this.y - 10)) {
                this.state = 'drinking';
                this.needs.thirst = Math.min(100, this.needs.thirst + dt * 0.05);
                if (this.needs.thirst > 90) {
                    this.brain.currentGoal = null;
                    this.state = 'idle';
                }
            } else {
                this.targetX = null;
            }
        }
    }
    
    goalFindFood(dt) {
        if (this.diet === 'carnivore') {
            const prey = this.findNearbyPrey(240);
            if (prey) {
                this.brain.currentGoal = 'hunt';
                this.brain.goalTarget = prey;
                this.goalHunt(dt);
                return;
            }
        }

        const foodBiomes = this.getFoodBiomes();
        if (foodBiomes.length === 0) {
            this.goalWander(dt);
            return;
        }

        if (!this.targetX) {
            const foodPos = this.findNearestBiome(foodBiomes, 200);
            if (foodPos) {
                this.targetX = foodPos.x;
                this.targetY = foodPos.y;
            } else {
                this.pickValidTarget(100);
            }
        }
        
        if (this.moveToTarget(dt)) {
            const biome = getBiomeAt(this.x, this.y);
            if (foodBiomes.includes(biome)) {
                this.state = 'eating';
                const daylightBonus = this.diet === 'photosynthesis' && gameTime >= 7 && gameTime < 18 ? 1.5 : 1;
                this.needs.hunger = Math.min(100, this.needs.hunger + dt * 0.03 * daylightBonus);
                if (this.needs.hunger > 90) {
                    this.brain.currentGoal = null;
                    this.state = 'idle';
                }
            } else {
                this.targetX = null;
            }
        }
    }
    
    goalFindMate(dt) {
        // Find opposite gender of same species nearby
        if (!this.brain.goalTarget) {
            const potentialMate = entities.find(e => 
                e !== this &&
                e.id === this.id &&
                e.isCreature &&
                e.gender !== this.gender &&
                e.age > e.stats.matureAge &&
                !e.mate &&
                this.distanceTo(e) < 200
            );
            
            if (potentialMate) {
                this.brain.goalTarget = potentialMate;
                this.targetX = potentialMate.x;
                this.targetY = potentialMate.y;
            } else {
                this.pickValidTarget(150);
            }
        }
        
        if (this.brain.goalTarget) {
            // Update target position (mate might move)
            this.targetX = this.brain.goalTarget.x;
            this.targetY = this.brain.goalTarget.y;
            
            if (this.distanceTo(this.brain.goalTarget) < 15) {
                // Close enough - attempt mating
                this.tryMate(this.brain.goalTarget);
            }
        }
        
        this.moveToTarget(dt);
    }
    
    tryMate(partner) {
        if (!partner || partner.dead) return;
        
        // Lower threshold for mating - only need 30 reproduction urge (was 50)
        if (this.needs.reproduction > 30 && partner.needs.reproduction > 30) {
            // Success! Create offspring
            const baseCount = 1 + Math.floor(Math.random() * 2); // 1-2 babies
            const reproBonus = (this.stats.reproductionRate || 1) + (partner.stats.reproductionRate || 1);
            const babyCount = Math.min(4, Math.floor(baseCount * (reproBonus / 2)));
            
            for (let i = 0; i < babyCount; i++) {
                // Create baby with slight position offset
                const offsetX = (Math.random() - 0.5) * 20;
                const offsetY = (Math.random() - 0.5) * 20;
                const baby = new Entity(this.definition, this.x + offsetX, this.y + offsetY);
                baby.age = 0;
                baby.parents = [this.uid, partner.uid];
                baby.tribe = this.tribe || partner.tribe; // Inherit tribe
                baby.generation = Math.max(this.generation || 1, partner.generation || 1) + 1;
                
                // =====================================================
                // ADVANCED GENETIC INHERITANCE SYSTEM
                // =====================================================
                
                // Mutation chance increases slightly with each generation
                const mutationChance = 0.1 + (baby.generation * 0.02);
                const isMutant = Math.random() < mutationChance;
                
                // Inherit all stats with potential mutations
                if (this.stats && partner.stats) {
                    // Intelligence - key stat for technology
                    const avgInt = (this.stats.intelligence + partner.stats.intelligence) / 2;
                    let mutation = (Math.random() - 0.5) * 3;
                    if (isMutant) mutation *= 2; // Double mutation effect
                    baby.stats.intelligence = Math.max(1, Math.round(avgInt + mutation));
                    
                    // Strength
                    const avgStr = (this.stats.strength + partner.stats.strength) / 2;
                    mutation = (Math.random() - 0.5) * 2;
                    if (isMutant) mutation *= 2;
                    baby.stats.strength = Math.max(1, Math.round(avgStr + mutation));
                    
                    // Speed
                    const avgSpd = (this.stats.speed + partner.stats.speed) / 2;
                    mutation = (Math.random() - 0.5) * 0.2;
                    if (isMutant) mutation *= 2;
                    baby.stats.speed = Math.max(0.3, parseFloat((avgSpd + mutation).toFixed(2)));
                    
                    // Lifespan - longer lived parents tend to have longer lived offspring
                    const avgLife = (this.stats.lifespan + partner.stats.lifespan) / 2;
                    mutation = (Math.random() - 0.5) * 20;
                    if (isMutant) mutation *= 2;
                    baby.stats.lifespan = Math.max(50, Math.round(avgLife + mutation));
                    
                    // Health inheritance
                    const avgHealth = ((this.maxHealth || 50) + (partner.maxHealth || 50)) / 2;
                    baby.maxHealth = Math.max(20, Math.round(avgHealth + (Math.random() - 0.5) * 10));
                    baby.health = baby.maxHealth;
                    
                    // Reproduction rate
                    baby.stats.reproductionRate = parseFloat((
                        ((this.stats.reproductionRate || 1) + (partner.stats.reproductionRate || 1)) / 2 +
                        (Math.random() - 0.5) * 0.2
                    ).toFixed(2));
                }
                
                // Personality inheritance with variation
                if (this.brain && partner.brain) {
                    baby.brain.personality = {
                        aggression: clampValue((this.brain.personality.aggression + partner.brain.personality.aggression) / 2 + (Math.random() - 0.5) * 0.2, 0, 1),
                        social: clampValue((this.brain.personality.social + partner.brain.personality.social) / 2 + (Math.random() - 0.5) * 0.2, 0, 1),
                        curiosity: clampValue((this.brain.personality.curiosity + partner.brain.personality.curiosity) / 2 + (Math.random() - 0.5) * 0.2, 0, 1),
                        bravery: clampValue((this.brain.personality.bravery + partner.brain.personality.bravery) / 2 + (Math.random() - 0.5) * 0.2, 0, 1)
                    };
                }
                
                // EVOLUTIONARY TRAITS - Special mutations
                baby.evolutionaryTraits = [];
                
                // Inherit parents' evolutionary traits
                if (this.evolutionaryTraits) {
                    this.evolutionaryTraits.forEach(trait => {
                        if (Math.random() < 0.7) baby.evolutionaryTraits.push(trait);
                    });
                }
                if (partner.evolutionaryTraits) {
                    partner.evolutionaryTraits.forEach(trait => {
                        if (Math.random() < 0.7 && !baby.evolutionaryTraits.includes(trait)) {
                            baby.evolutionaryTraits.push(trait);
                        }
                    });
                }
                
                // Chance for NEW evolutionary trait (rare!)
                if (isMutant && Math.random() < 0.3) {
                    const possibleTraits = [
                        'enhanced_sight',      // +50% detection range
                        'thick_fur',           // +20% cold resistance
                        'fast_metabolism',     // Faster need recovery but faster hunger
                        'night_vision',        // Full sight at night
                        'strong_lungs',        // Can swim longer
                        'camouflage',          // Harder to detect by predators
                        'alpha_genes',         // +20% strength, natural leader
                        'longevity',           // +30% lifespan
                        'quick_learner',       // +50% XP gain
                        'resilient'            // +25% max health
                    ];
                    
                    const newTrait = possibleTraits[Math.floor(Math.random() * possibleTraits.length)];
                    if (!baby.evolutionaryTraits.includes(newTrait)) {
                        baby.evolutionaryTraits.push(newTrait);
                        console.log(`🧬 MUTATION! ${baby.id} evolved ${newTrait}!`);
                        
                        // Apply trait effects
                        applyEvolutionaryTrait(baby, newTrait);
                    }
                }
                
                // Apply existing traits
                baby.evolutionaryTraits.forEach(trait => applyEvolutionaryTrait(baby, trait));
                
                this.children.push(baby.uid);
                partner.children.push(baby.uid);
                
                // Add baby to world
                entities.push(baby);
                
                const mutantLabel = isMutant ? ' [MUTANT]' : '';
                const traitsLabel = baby.evolutionaryTraits.length > 0 ? ` Traits: ${baby.evolutionaryTraits.join(', ')}` : '';
                console.log(`👶 New ${this.id} born! Gen ${baby.generation} | Int: ${baby.stats.intelligence || 'N/A'} | Str: ${baby.stats.strength || 'N/A'}${mutantLabel}${traitsLabel}`);
            }
            
            // Reset reproduction need
            this.needs.reproduction = 0;
            partner.needs.reproduction = 0;
            
            // DON'T lock mates permanently - allow future mating
            // this.mate = partner.uid; // REMOVED - allows multiple offspring
            // partner.mate = this.uid; // REMOVED
            
            // Just set a short cooldown instead
            this.mateCooldown = 5000; // Can't mate again for 5 seconds
            partner.mateCooldown = 5000;
            
            // Clear goals
            this.brain.currentGoal = null;
            this.brain.goalTarget = null;
            partner.brain.currentGoal = null;
            partner.brain.goalTarget = null;
        }
    }
    
    goalRest(dt) {
        this.state = 'resting';
        this.needs.energy = Math.min(100, this.needs.energy + dt * 0.02);
        if (this.needs.energy > 90) {
            this.brain.currentGoal = null;
            this.state = 'idle';
        }
    }
    
    goalSocialize(dt) {
        // Find nearby same species
        if (!this.brain.goalTarget) {
            const friend = entities.find(e => 
                e !== this &&
                e.id === this.id &&
                e.isCreature &&
                !e.dead &&
                this.distanceTo(e) < 100
            );
            if (friend) {
                this.brain.goalTarget = friend;
            }
        }
        
        if (this.brain.goalTarget) {
            this.targetX = this.brain.goalTarget.x;
            this.targetY = this.brain.goalTarget.y;
            
            if (this.distanceTo(this.brain.goalTarget) < 20) {
                this.state = 'socializing';
                const other = this.brain.goalTarget;
                
                // Both entities socialize
                this.needs.social = Math.min(100, this.needs.social + dt * 0.015);
                if (other.needs) {
                    other.needs.social = Math.min(100, other.needs.social + dt * 0.01);
                }
                
                // Build relationship
                this.buildRelationship(other, 'friend', dt * 0.001);
                
                // Random social interactions
                if (Math.random() < 0.005) {
                    const interactions = ['sohbet', 'gülüşme', 'selamlaşma', 'el sallama'];
                    const interaction = interactions[Math.floor(Math.random() * interactions.length)];
                    // Could add floating text here
                }
                
                // Share knowledge (water/food sources)
                if (Math.random() < 0.01) {
                    this.shareKnowledge(other);
                }
                
                // End socializing after a while
                if (this.needs.social > 80 || Math.random() < 0.01) {
                    this.brain.currentGoal = null;
                    this.brain.goalTarget = null;
                    this.state = 'idle';
                }
            } else {
                this.moveToTarget(dt);
            }
        } else {
            this.goalWander(dt);
        }
    }
    
    // Build relationship with another entity
    buildRelationship(other, type, amount) {
        if (!this.relationships) this.relationships = {};
        
        if (!this.relationships[other.uid]) {
            this.relationships[other.uid] = {
                type: type,
                value: 0,
                lastInteraction: dayCount
            };
        }
        
        const rel = this.relationships[other.uid];
        rel.value = Math.min(100, Math.max(-100, rel.value + amount));
        rel.lastInteraction = dayCount;
        
        // Upgrade relationship type based on value
        if (rel.value > 70 && type === 'friend') {
            rel.type = 'close_friend';
        } else if (rel.value < -50) {
            rel.type = 'enemy';
        }
    }
    
    // Share knowledge with another entity
    shareKnowledge(other) {
        if (!other.brain || !other.brain.memory) return;
        
        // Share known water sources
        if (this.brain.memory.knownWaterSources.length > 0) {
            const source = this.brain.memory.knownWaterSources[0];
            if (!other.brain.memory.knownWaterSources.includes(source)) {
                other.brain.memory.knownWaterSources.push(source);
            }
        }
        
        // Share known food sources
        if (this.brain.memory.knownFoodSources.length > 0) {
            const source = this.brain.memory.knownFoodSources[0];
            if (!other.brain.memory.knownFoodSources.includes(source)) {
                other.brain.memory.knownFoodSources.push(source);
            }
        }
    }

    
    goalWander(dt) {
        // If no target, pick a new one
        if (!this.targetX || !this.targetY) {
            // FLOCKING BEHAVIOR: Move towards friends
            let centerX = 0, centerY = 0, count = 0;
            
            // Look for friends nearby
            const friends = entities.filter(e => 
                e !== this && 
                e.id === this.id && 
                !e.dead && 
                this.distanceTo(e) < 150
            );
            
            if (friends.length > 0) {
                // Calculate center of mass of group
                friends.forEach(f => {
                    centerX += f.x;
                    centerY += f.y;
                    count++;
                });
                centerX /= count;
                centerY /= count;
                
                // Try to find a valid point near the group center
                let foundValid = false;
                for (let i = 0; i < 5; i++) {
                    const angle = Math.random() * Math.PI * 2;
                    const radius = 20 + Math.random() * 40;
                    const tx = centerX + Math.cos(angle) * radius;
                    const ty = centerY + Math.sin(angle) * radius;
                    
                    // Check bounds
                    if (tx < 0 || tx >= MAP_W * PIXEL || ty < 0 || ty >= MAP_H * PIXEL) continue;
                    
                    if (this.canOccupy(tx, ty)) {
                        this.targetX = tx;
                        this.targetY = ty;
                        foundValid = true;
                        // Set state to show flocking
                        if (Math.random() < 0.2) this.state = 'flocking';
                        break;
                    }
                }
                
                // If couldn't find valid flocking point, just random wander
                if (!foundValid) {
                     this.pickValidTarget(120);
                }
            } else {
                // No friends? Random wander
                this.pickValidTarget(120); // slightly larger range
                if (Math.random() < 0.1) this.state = 'exploring';
            }
        }
        
        // Move
        if (this.moveToTarget(dt)) {
            // Reached target
            this.state = 'idle';
            this.brain.currentGoal = null; // Clear goal to allow re-thinking immediately
            
            // Randomly pause for a moment
            if (Math.random() < 0.5) {
                this.targetX = null; // Force pick new target next frame if goal persists
            }
        }
    }
    
    // Hunt prey
    goalHunt(dt) {
        const prey = this.brain.goalTarget;
        
        if (!prey || prey.dead) {
            this.brain.currentGoal = null;
            this.brain.goalTarget = null;
            return;
        }
        
        // Chase prey
        this.targetX = prey.x;
        this.targetY = prey.y;
        this.state = 'hunting';
        
        const distance = this.distanceTo(prey);
        
        if (distance < 15) {
            // Attack!
            this.attack(prey);
            
            // If prey died, stop hunting
            if (prey.dead) {
                this.brain.currentGoal = null;
                this.brain.goalTarget = null;
            }
        } else if (distance > 200) {
            // Too far, give up
            this.brain.currentGoal = null;
            this.brain.goalTarget = null;
        } else {
            this.moveToTarget(dt);
        }
    }
    
    // Flee from predator
    goalFlee(dt) {
        const predator = this.brain.goalTarget;
        
        if (!predator || predator.dead) {
            this.brain.currentGoal = null;
            this.brain.goalTarget = null;
            return;
        }
        
        this.state = 'fleeing';
        
        // Run away from predator
        const dx = this.x - predator.x;
        const dy = this.y - predator.y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        
        if (dist > 150) {
            // Safe distance, stop fleeing
            this.brain.currentGoal = null;
            this.brain.goalTarget = null;
            this.state = 'idle';
            return;
        }
        
        // Calculate escape direction
        const slowFactor = this.statusEffects?.slowed?.factor || 1;
        const fleeSpeed = this.speed * slowFactor * 1.5 * dt * 0.03;
        const nextX = this.x + (dx / dist) * fleeSpeed;
        const nextY = this.y + (dy / dist) * fleeSpeed;
        
        // Check terrain
        const canMove = this.canOccupy(nextX, nextY);
        
        if (canMove) {
            this.x = nextX;
            this.y = nextY;
        } else {
            // Cornered! Pick random escape direction
            const angle = Math.random() * Math.PI * 2;
            this.x += Math.cos(angle) * fleeSpeed;
            this.y += Math.sin(angle) * fleeSpeed;
        }
        
        // Reduce energy while fleeing
        this.needs.energy -= dt * 0.001;
    }
    
    // Gather resources (humans only)
    goalGather(dt) {
        if (!this.tribe) {
            this.brain.currentGoal = null;
            return;
        }
        
        // Determine what to gather based on biome
        const biome = getBiomeAt(this.x, this.y);
        
        if (!this.targetX) {
            // Look for forest for wood
            const forestPos = this.findNearestBiome(['FOREST', 'JUNGLE'], 150);
            if (forestPos) {
                this.targetX = forestPos.x;
                this.targetY = forestPos.y;
            } else {
                this.goalWander(dt);
                return;
            }
        }
        
        if (this.moveToTarget(dt)) {
            const currentBiome = getBiomeAt(this.x, this.y);
            
            if (currentBiome === 'FOREST' || currentBiome === 'JUNGLE') {
                this.state = 'gathering';
                
                // Gather wood
                if (Math.random() < 0.1) {
                    this.gatherResource('wood');
                    console.log(`${this.id} gathered wood for tribe`);
                }
                
                // Done after some time
                if (Math.random() < 0.02) {
                    this.brain.currentGoal = null;
                    this.targetX = null;
                    this.state = 'idle';
                }
            } else if (currentBiome === 'MOUNTAIN' || currentBiome === 'MOUNTAIN_PEAK') {
                this.state = 'gathering';
                
                // Gather stone
                if (Math.random() < 0.1) {
                    this.gatherResource('stone');
                    console.log(`${this.id} gathered stone for tribe`);
                }
                
                if (Math.random() < 0.02) {
                    this.brain.currentGoal = null;
                    this.targetX = null;
                    this.state = 'idle';
                }
            } else {
                this.targetX = null;
            }
        }
    }

    canOccupy(x, y) {
        if (x < 0 || x >= MAP_W * PIXEL || y < 0 || y >= MAP_H * PIXEL) return false;

        const biome = getBiomeAt(x, y);
        if (!biome) return false;
        if (this.isBiomeForbiddenByGod?.(biome)) return false;

        if (this.stats?.flying || this.abilities?.includes('flight')) return true;

        const water = WATER_BIOMES.includes(biome);
        if (this.stats?.amphibious) return true;
        if (this.stats?.aquatic) return water;
        return !water;
    }

    findNearestValidPosition(maxRange = 300) {
        const startX = Math.floor(this.x / PIXEL);
        const startY = Math.floor(this.y / PIXEL);
        const searchRadius = Math.floor(maxRange / PIXEL);

        for (let r = 1; r <= searchRadius; r++) {
            for (let angle = 0; angle < Math.PI * 2; angle += 0.35) {
                const checkX = Math.floor(startX + Math.cos(angle) * r);
                const checkY = Math.floor(startY + Math.sin(angle) * r);
                const worldX = checkX * PIXEL + PIXEL / 2;
                const worldY = checkY * PIXEL + PIXEL / 2;
                if (this.canOccupy(worldX, worldY)) {
                    return { x: worldX, y: worldY, biome: getBiomeAt(worldX, worldY) };
                }
            }
        }

        return null;
    }

    findNearestValidAdjacentTo(worldX, worldY, radius = 48) {
        let best = null;
        let bestDist = Infinity;
        for (let r = PIXEL; r <= radius; r += PIXEL) {
            for (let angle = 0; angle < Math.PI * 2; angle += 0.4) {
                const x = worldX + Math.cos(angle) * r;
                const y = worldY + Math.sin(angle) * r;
                if (!this.canOccupy(x, y)) continue;
                const nearWater = isWater(x + 8, y) || isWater(x - 8, y) || isWater(x, y + 8) || isWater(x, y - 8);
                const dist = Math.hypot(this.x - x, this.y - y);
                if (nearWater && dist < bestDist) {
                    best = { x, y, biome: getBiomeAt(x, y) };
                    bestDist = dist;
                }
            }
            if (best) return best;
        }
        return null;
    }

    pickValidTarget(range) {
        // Try to find a valid land position
        for (let i = 0; i < 10; i++) {
            const newX = this.x + (Math.random() - 0.5) * range * 2;
            const newY = this.y + (Math.random() - 0.5) * range * 2;
            
            if (this.canOccupy(newX, newY)) {
                this.targetX = newX;
                this.targetY = newY;
                return;
            }
        }
        
        // Fallback - just stay in bounds
        this.targetX = Math.max(PIXEL * 5, Math.min(MAP_W * PIXEL - PIXEL * 5, this.x + (Math.random() - 0.5) * 50));
        this.targetY = Math.max(PIXEL * 5, Math.min(MAP_H * PIXEL - PIXEL * 5, this.y + (Math.random() - 0.5) * 50));
    }

    emergencyMoveToTarget(dt) {
        if (!this.targetX || !this.targetY) return false;

        const dx = this.targetX - this.x;
        const dy = this.targetY - this.y;
        const dist = Math.sqrt(dx * dx + dy * dy);

        if (dist < 5) return true;

        const moveSpeed = Math.max(0.35, this.speed * 0.75) * dt * 0.03;
        const nextX = Math.max(0, Math.min(MAP_W * PIXEL - 1, this.x + (dx / dist) * moveSpeed));
        const nextY = Math.max(0, Math.min(MAP_H * PIXEL - 1, this.y + (dy / dist) * moveSpeed));

        this.x = nextX;
        this.y = nextY;
        this.facingRight = dx > 0;
        this.state = this.getTerrainMismatchReason(getBiomeAt(this.x, this.y)) === 'drowning' ? 'swimming' : 'stranded';
        return false;
    }
    
    moveToTarget(dt) {
        if (!this.targetX || !this.targetY) return false;
        
        const dx = this.targetX - this.x;
        const dy = this.targetY - this.y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        
        if (dist < 5) {
            return true; // Reached target
        }
        
        // Base movement vector
        const slowFactor = this.statusEffects?.slowed?.factor || 1;
        const moveSpeed = this.speed * slowFactor * dt * 0.03;
        const dirX = dx / dist;
        const dirY = dy / dist;
        
        // Try direct path first
        if (this.tryMove(this.x + dirX * moveSpeed, this.y + dirY * moveSpeed)) {
            this.state = this.stats?.flying ? 'fly' : (this.stats?.aquatic ? 'swim' : 'walk');
            this.facingRight = dx > 0;
            return false;
        }
        
        // Blocked! Try +- 45 degrees
        const angle = Math.atan2(dy, dx);
        const offsets = [0.5, -0.5, 1.0, -1.0, 1.5, -1.5]; // Angles in radians
        
        for (let offset of offsets) {
            const tryAngle = angle + offset;
            const tryX = this.x + Math.cos(tryAngle) * moveSpeed;
            const tryY = this.y + Math.sin(tryAngle) * moveSpeed;
            
            if (this.tryMove(tryX, tryY)) {
                this.state = this.stats?.flying ? 'fly' : (this.stats?.aquatic ? 'swim' : 'walk');
                this.facingRight = Math.cos(tryAngle) > 0;
                return false;
            }
        }
        
        // Completely stuck or blocked - give up on this target
        this.targetX = null;
        this.targetY = null;
        
        return false;
    }

    tryMove(x, y) {
        const canMove = this.canOccupy(x, y);
        
        if (canMove || this.behaviorType === 'projectile') {
            this.x = x;
            this.y = y;
            return true;
        }
        return false;
    }
    
    findNearestBiome(biomeTypes, maxRange) {
        const startX = Math.floor(this.x / PIXEL);
        const startY = Math.floor(this.y / PIXEL);
        const searchRadius = Math.floor(maxRange / PIXEL);
        
        let nearest = null;
        let nearestDist = Infinity;
        
        for (let r = 1; r <= searchRadius; r++) {
            for (let angle = 0; angle < Math.PI * 2; angle += 0.5) {
                const checkX = Math.floor(startX + Math.cos(angle) * r);
                const checkY = Math.floor(startY + Math.sin(angle) * r);
                
                if (checkX >= 0 && checkX < MAP_W && checkY >= 0 && checkY < MAP_H) {
                    const biome = worldMap[checkY]?.[checkX];
                    if (biomeTypes.includes(biome)) {
                        const dist = r;
                        if (dist < nearestDist) {
                            nearestDist = dist;
                            nearest = { x: checkX * PIXEL, y: checkY * PIXEL };
                        }
                    }
                }
            }
            if (nearest) break;
        }
        
        return nearest;
    }
    
    distanceTo(other) {
        const dx = other.x - this.x;
        const dy = other.y - this.y;
        return Math.sqrt(dx * dx + dy * dy);
    }
    
    die(cause) {
        this.dead = true;
        this.state = 'dead';
        console.log(`${this.id} died from ${cause} at age ${this.age.toFixed(1)}`);
    }
    
    updateNonCreature(dt) {
        // Handle non-creature entities (events, effects, structures)
        switch (this.behaviorType) {
            case 'projectile':
                this.updateProjectile(dt);
                break;
            case 'spread':
                this.updateSpread(dt);
                break;
            case 'pulse':
                this.scale = 1 + Math.sin(this.animFrame * 0.1) * 0.2;
                break;
            case 'stationary':
            default:
                // Do nothing
                break;
        }
        
        // AI-powered interactions for effects (fire, water, etc.)
        // Only check occasionally for performance
        if (Math.random() < 0.02) {
            this.checkEnvironmentInteraction();
        }
    }
    
    // Check for environmental interactions using AI
    async checkEnvironmentInteraction() {
        // Get nearby entities
        const nearby = entities.filter(e => 
            e !== this && !e.dead && this.distanceTo(e) < 30
        );
        
        if (nearby.length === 0) return;
        
        // Handle known interactions immediately (no AI needed)
        if (this.id === 'fire') {
            // Fire burns things
            nearby.forEach(target => {
                if (['tree', 'grass', 'house'].includes(target.id)) {
                    // Spread fire
                    if (Math.random() < 0.1 && !target.burning) {
                        target.burning = true;
                        target.opacity -= 0.01;
                        console.log(`🔥 Fire spread to ${target.id}!`);
                    }
                }
                if (target.isCreature) {
                    target.takeDamage(5);
                    console.log(`🔥 ${target.id} got burned!`);
                }
            });
            return;
        }
        
        if (this.id === 'water') {
            // Water extinguishes fire
            nearby.forEach(target => {
                if (target.id === 'fire') {
                    target.dead = true;
                    console.log(`💧 Water extinguished fire!`);
                }
                if (target.burning) {
                    target.burning = false;
                    console.log(`💧 Water stopped burning on ${target.id}!`);
                }
            });
            return;
        }
        
        // For unknown effects, query AI
        const nearbyInfo = nearby.slice(0, 5).map(e => ({
            id: e.id,
            isCreature: e.isCreature,
            distance: this.distanceTo(e)
        }));
        
        const context = {
            biome: getBiomeAt(this.x, this.y),
            nearbyEntities: nearbyInfo,
            timeOfDay: gameTime
        };
        
        // Query AI for interaction
        const result = await queryInteraction(this, context, 'interact');
        if (result.success && result.interaction) {
            applyInteraction(this, result.interaction);
        }
    }
    
    distanceTo(other) {
        if (!other) return Infinity;
        const dx = other.x - this.x;
        const dy = other.y - this.y;
        return Math.sqrt(dx * dx + dy * dy);
    }
    
    updateProjectile(dt) {
        this.y += this.vy * dt * 0.05;
        
        if (this.y >= MAP_H * PIXEL * 0.5) {
            this.state = 'impact';
            this.behaviorType = 'decay';
            this.lifetime = this.realAge + 2000;
            
            for (let i = 0; i < 20; i++) {
                this.particles.push({
                    x: 0, y: 0,
                    vx: (Math.random() - 0.5) * 5,
                    vy: -Math.random() * 5,
                    life: 1,
                    color: this.definition.visuals?.primaryColor || '#ff6600'
                });
            }
            camera.shakeAmount = 10;
        }
    }
    
    updateSpread(dt) {
        this.scale += dt * 0.0005;
        if (this.scale > 3) {
            this.opacity -= dt * 0.001;
        }

        if (this.id === 'fire' && Math.random() < 0.04) {
            applyTerrainEffect(this.x, this.y, 18 * this.scale, 'burn');
        }

        if (this.id === 'frost' && Math.random() < 0.03) {
            applyTerrainEffect(this.x, this.y, 18 * this.scale, 'freeze');
        }
    }
    
    updateParticles(dt) {
        const particleTypes = this.definition.visuals?.particles || [];
        if (particleTypes.length > 0 && Math.random() < 0.1) {
            const type = particleTypes[Math.floor(Math.random() * particleTypes.length)];
            this.particles.push(this.createParticle(type));
        }
        
        this.particles = this.particles.filter(p => {
            p.x += p.vx;
            p.y += p.vy;
            p.vy += 0.1;
            p.life -= dt * 0.001;
            return p.life > 0;
        });
    }
    
    createParticle(type) {
        const colors = {
            fire: '#ff4400',
            smoke: '#555555',
            sparkle: '#ffff00',
            water: '#4488ff',
            dust: '#aa8866',
            magic: '#aa00ff',
            debris: '#666666'
        };
        return {
            x: 0, y: 0,
            vx: (Math.random() - 0.5) * 2,
            vy: -Math.random() * 2 - 1,
            life: 1,
            color: colors[type] || '#ffffff',
            size: 2 + Math.random() * 3
        };
    }
    
    render(ctx, camX, camY, zoom) {
        const screenX = this.x * zoom - camX;
        const screenY = this.y * zoom - camY;
        
        // Skip if off screen
        if (screenX < -50 || screenX > canvas.width + 50 ||
            screenY < -50 || screenY > canvas.height + 50) {
            return;
        }
        
        ctx.save();
        ctx.translate(screenX, screenY);
        ctx.scale(this.scale, this.scale);
        ctx.rotate(this.rotation);
        ctx.globalAlpha = this.opacity;
        
        // Draw Tribe indicator (colored aura)
        if (this.tribe) {
            this.drawTribeIndicator(ctx, zoom);
        }

        // Draw entity based on shape
        this.drawShape(ctx, zoom);
        
        // Draw particles
        this.drawParticles(ctx);
        
        // Draw glow effect
        if (this.definition.visuals?.glow) {
            this.drawGlow(ctx, zoom);
        }
        
        ctx.restore();
        
        // Draw health bar and status (after restore for proper positioning)
        if (this.isCreature && this.health < this.maxHealth && !this.dead) {
            this.drawHealthBar(ctx, screenX, screenY, zoom);
        }
        
        // Draw status indicator (emoji) above entity
        if (this.isCreature && !this.dead) {
            this.drawStatusIndicator(ctx, screenX, screenY, zoom);
        }
        
        // Draw damage flash
        if (this.damageFlash > 0) {
            this.damageFlash--;
            ctx.save();
            ctx.translate(screenX, screenY);
            ctx.globalCompositeOperation = 'source-atop';
            ctx.fillStyle = 'rgba(255, 0, 0, 0.5)';
            ctx.fillRect(-20, -20, 40, 40);
            ctx.restore();
        }
    }
    
    drawHealthBar(ctx, screenX, screenY, zoom) {
        const barWidth = 20;
        const barHeight = 3;
        const healthPercent = this.health / this.maxHealth;
        
        const x = screenX - barWidth / 2;
        const y = screenY - 25 * Math.min(1, zoom);
        
        // Background
        ctx.fillStyle = 'rgba(0, 0, 0, 0.5)';
        ctx.fillRect(x, y, barWidth, barHeight);
        
        // Health fill
        const healthColor = healthPercent > 0.5 ? '#4CAF50' : 
                           healthPercent > 0.25 ? '#FF9800' : '#f44336';
        ctx.fillStyle = healthColor;
        ctx.fillRect(x, y, barWidth * healthPercent, barHeight);
        
        // Border
        ctx.strokeStyle = '#000';
        ctx.lineWidth = 0.5;
        ctx.strokeRect(x, y, barWidth, barHeight);
    }
    
    // Draw status indicator above entity
    drawStatusIndicator(ctx, screenX, screenY, zoom) {
        if (!this.isCreature || this.dead) return;
        if (zoom < 1) return; // Only show when zoomed in
        
        let emoji = '';
        let showIndicator = true;
        
        // Determine status emoji
        if (this.state === 'fleeing') {
            emoji = '😰';
        } else if (this.brain?.currentGoal === 'escape_terrain' || this.state === 'swimming' || this.state === 'stranded') {
            emoji = '⚠️';
        } else if (this.state === 'hunting') {
            emoji = '🎯';
        } else if (this.state === 'attacking') {
            emoji = '⚔️';
        } else if (this.state === 'socializing') {
            emoji = '💬';
        } else if (this.state === 'gathering') {
            emoji = '⛏️';
        } else if (this.state === 'flocking') {
            emoji = '🐾'; // Paw prints for herd behavior
        } else if (this.state === 'exploring') {
            emoji = '🔭'; // Telescope for exploring
        } else if (this.state === 'resting') {
            emoji = '💤';
        } else if (this.needs.hunger < 20) {
            emoji = '🍖';
        } else if (this.needs.thirst < 20) {
            emoji = '💧';
        } else if (this.needs.reproduction > 80 && this.age > this.stats.matureAge) {
            emoji = '💕';
        } else if (this.brain?.currentGoal === 'find_food') { // Explicit goal indicators
            emoji = '🍎';
        } else if (this.brain?.currentGoal === 'find_water') {
            emoji = '💧';
        } else {
            showIndicator = false;
        }
        
        if (showIndicator && emoji) {
            ctx.font = '10px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(emoji, screenX, screenY - 30 * Math.min(1, zoom));
        }
    }
    
    drawShape(ctx, zoom) {
        const entityId = this.id.toLowerCase();
        
        // Check if we have a hardcoded sprite
        if (typeof SPRITES !== 'undefined' && SPRITES[entityId]) {
            this.drawPixelSprite(ctx, zoom, SPRITES[entityId]);
            return;
        }
        
        // Fallback to procedural drawing for AI-generated entities
        this.drawProceduralShape(ctx, zoom);
    }
    
    drawPixelSprite(ctx, zoom, spriteData) {
        const pixelSize = Math.max(1, Math.floor(zoom * 0.8));
        const { w, h } = spriteData.size;
        
        // Determine which animation to use
        let animName = 'idle';
        if (this.state === 'walk' && spriteData.frames.walk) animName = 'walk';
        if (this.state === 'fly' && spriteData.frames.fly) animName = 'fly';
        if (this.state === 'swim' && spriteData.frames.swim) animName = 'swim';
        if (this.behaviorType === 'projectile' && spriteData.frames.fall) animName = 'fall';
        
        const frames = spriteData.frames[animName] || spriteData.frames.idle;
        const frameIndex = Math.floor(this.animFrame * 0.15) % frames.length;
        const frame = frames[frameIndex];
        
        // Calculate offset to center the sprite
        const offsetX = -(w * pixelSize) / 2;
        const offsetY = -(h * pixelSize) / 2;
        
        // Get custom colors for variation (especially for humans)
        const customColors = this.getCustomColors();
        
        // Draw each pixel
        for (let y = 0; y < frame.length; y++) {
            const row = frame[y];
            for (let x = 0; x < row.length; x++) {
                const char = row[x];
                if (char === '_' || char === ' ') continue; // Transparent
                
                // Use custom color if available, otherwise default
                let color = customColors[char] || COLORS[char];
                if (!color) continue;
                
                ctx.fillStyle = color;
                ctx.fillRect(
                    offsetX + x * pixelSize,
                    offsetY + y * pixelSize,
                    pixelSize,
                    pixelSize
                );
            }
        }
        
        // Flip sprite based on facing direction
        if (!this.facingRight) {
            ctx.scale(-1, 1);
        }
    }
    
    // Get custom colors for entity variation
    getCustomColors() {
        if (!this.isCreature) return {};
        
        // Initialize variation if not set
        if (!this.colorVariation) {
            this.initColorVariation();
        }
        
        return this.colorVariation;
    }
    
    initColorVariation() {
        this.colorVariation = {};
        
        // Different variations for different creatures
        if (this.id === 'human') {
            // Hair colors
            const hairColors = ['#4A3728', '#8B6914', '#1a1a1a', '#8B4513', '#DAA520', '#CD853F', '#A52A2A'];
            // Skin tones
            const skinTones = ['#FFD5B5', '#D4A574', '#8D5524', '#C68642', '#FFDFC4'];
            // Clothes colors - different for gender
            const maleClothes = ['#4169E1', '#228B22', '#8B4513', '#2F4F4F', '#4682B4', '#556B2F'];
            const femaleClothes = ['#C41E3A', '#9932CC', '#FF69B4', '#20B2AA', '#DB7093', '#DA70D6'];
            
            // Use uid hash for consistent variation
            const hash = this.uid ? this.uid.split('').reduce((a, b) => a + b.charCodeAt(0), 0) : Math.random() * 1000;
            
            const hairIndex = hash % hairColors.length;
            const skinIndex = Math.floor(hash / 10) % skinTones.length;
            const clothesIndex = Math.floor(hash / 100) % (this.gender === 'female' ? femaleClothes.length : maleClothes.length);
            
            this.colorVariation = {
                'H': hairColors[hairIndex], // Hair dark
                'h': hairColors[(hairIndex + 1) % hairColors.length], // Hair light
                'S': skinTones[skinIndex], // Skin
                's': skinTones[skinIndex], // Skin (alternate)
                'L': this.gender === 'female' ? femaleClothes[clothesIndex] : maleClothes[clothesIndex], // Clothes
                'R': this.gender === 'female' ? femaleClothes[clothesIndex] : maleClothes[clothesIndex], // Red clothes
            };
        } else if (this.id === 'wolf' || this.id === 'lion') {
            // Fur color variations
            const furColors = {
                wolf: ['#808080', '#696969', '#A9A9A9', '#5C5C5C'],
                lion: ['#FF8C00', '#DAA520', '#CD853F', '#D2691E']
            };
            const colors = furColors[this.id] || furColors.wolf;
            const hash = this.uid ? this.uid.split('').reduce((a, b) => a + b.charCodeAt(0), 0) : 0;
            const furIndex = hash % colors.length;
            
            this.colorVariation = {
                'G': colors[furIndex],
                'O': colors[furIndex]
            };
        }
    }
    
    drawProceduralShape(ctx, zoom) {
        const vis = this.definition.visuals || {};
        const size = this.getSize() * zoom;
        const primary = vis.primaryColor || '#ffffff';
        const secondary = vis.secondaryColor || primary;
        const accent = vis.accentColor || vis.glowColor || '#ffffff';
        const shape = vis.shape || 'circle';
        const abilities = uniqueArray(this.abilities, vis.abilities);
        const traits = uniqueArray(this.traits, vis.traits);
        
        // Animation offset for walking
        const walkOffset = this.state === 'walk' ? Math.sin(this.animFrame * 0.5) * 2 : 0;
        
        ctx.fillStyle = primary;
        
        switch (shape) {
            case 'circle':
                ctx.beginPath();
                ctx.arc(0, walkOffset, size / 2, 0, Math.PI * 2);
                ctx.fill();
                break;
                
            case 'square':
                ctx.fillRect(-size/2, -size/2 + walkOffset, size, size);
                break;
                
            case 'triangle':
                ctx.beginPath();
                ctx.moveTo(0, -size/2);
                ctx.lineTo(-size/2, size/2);
                ctx.lineTo(size/2, size/2);
                ctx.fill();
                break;
                
            case 'diamond':
                ctx.beginPath();
                ctx.moveTo(0, -size/2);
                ctx.lineTo(-size/2, 0);
                ctx.lineTo(0, size/2);
                ctx.lineTo(size/2, 0);
                ctx.fill();
                break;
                
            case 'humanoid':
                // Pixel art style humanoid
                const ps = size / 8;
                // Head
                ctx.fillRect(-ps * 1.5, -size/2 + walkOffset, ps * 3, ps * 3);
                // Eyes
                ctx.fillStyle = '#000';
                ctx.fillRect(-ps, -size/2 + ps + walkOffset, ps * 0.5, ps * 0.5);
                ctx.fillRect(ps * 0.5, -size/2 + ps + walkOffset, ps * 0.5, ps * 0.5);
                // Body
                ctx.fillStyle = secondary;
                ctx.fillRect(-ps * 2, -size/2 + ps * 3 + walkOffset, ps * 4, ps * 4);
                // Legs
                ctx.fillStyle = primary;
                const legAnim = Math.sin(this.animFrame * 0.3) * ps;
                ctx.fillRect(-ps * 1.5, -size/2 + ps * 7 + legAnim, ps * 1.5, ps * 3);
                ctx.fillRect(0, -size/2 + ps * 7 - legAnim, ps * 1.5, ps * 3);
                break;
                
            case 'quadruped':
                // Pixel art style quadruped
                const qs = size / 10;
                // Body
                ctx.fillRect(-qs * 4, -qs * 1.5 + walkOffset, qs * 8, qs * 3);
                // Head
                ctx.beginPath();
                ctx.arc(qs * 3.5, -qs + walkOffset, qs * 2, 0, Math.PI * 2);
                ctx.fill();
                // Eye
                ctx.fillStyle = '#000';
                ctx.fillRect(qs * 4, -qs * 1.5 + walkOffset, qs * 0.5, qs * 0.5);
                // Legs
                ctx.fillStyle = secondary;
                const qlegAnim = Math.sin(this.animFrame * 0.3) * qs * 0.5;
                ctx.fillRect(-qs * 3, qs * 1.5 + qlegAnim, qs, qs * 2);
                ctx.fillRect(-qs, qs * 1.5 - qlegAnim, qs, qs * 2);
                ctx.fillRect(qs, qs * 1.5 + qlegAnim, qs, qs * 2);
                ctx.fillRect(qs * 2.5, qs * 1.5 - qlegAnim, qs, qs * 2);
                // Tail
                ctx.fillStyle = primary;
                ctx.fillRect(-qs * 5, -qs * 0.5, qs * 1.5, qs);
                break;

            case 'quadruped_shell':
                const sh = size / 10;
                ctx.fillStyle = secondary;
                ctx.beginPath();
                ctx.ellipse(-sh, walkOffset, sh * 4.2, sh * 2.8, 0, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillStyle = primary;
                ctx.beginPath();
                ctx.ellipse(-sh, walkOffset - sh * 0.3, sh * 3, sh * 1.8, 0, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillStyle = accent;
                ctx.fillRect(-sh * 3, -sh * 0.8 + walkOffset, sh * 4, sh * 0.45);
                ctx.fillRect(-sh * 2, sh * 0.4 + walkOffset, sh * 3, sh * 0.45);
                ctx.fillStyle = primary;
                ctx.beginPath();
                ctx.arc(sh * 3, -sh * 0.5 + walkOffset, sh * 1.4, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillStyle = '#050505';
                ctx.fillRect(sh * 3.3, -sh * 0.9 + walkOffset, sh * 0.35, sh * 0.35);
                ctx.fillStyle = secondary;
                ctx.fillRect(-sh * 3.2, sh * 2.2 + walkOffset, sh, sh * 1.4);
                ctx.fillRect(-sh * 0.8, sh * 2.2 - walkOffset, sh, sh * 1.4);
                ctx.fillRect(sh * 1.2, sh * 2.0 + walkOffset, sh, sh * 1.4);
                break;

            case 'winged_quadruped':
                const wq = size / 11;
                ctx.fillStyle = secondary;
                const flap = Math.sin(this.animFrame * 0.35) * wq;
                ctx.beginPath();
                ctx.moveTo(-wq * 1.5, -wq + walkOffset);
                ctx.lineTo(-wq * 6, -wq * 4 - flap);
                ctx.lineTo(-wq * 4, wq * 0.8 + walkOffset);
                ctx.fill();
                ctx.beginPath();
                ctx.moveTo(wq * 0.5, -wq + walkOffset);
                ctx.lineTo(wq * 5, -wq * 4 - flap);
                ctx.lineTo(wq * 3.2, wq * 0.8 + walkOffset);
                ctx.fill();
                ctx.fillStyle = primary;
                ctx.fillRect(-wq * 4, -wq * 1.5 + walkOffset, wq * 7, wq * 3);
                ctx.beginPath();
                ctx.arc(wq * 3.2, -wq + walkOffset, wq * 1.8, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillRect(-wq * 3.2, wq * 1.5 + walkOffset, wq, wq * 2);
                ctx.fillRect(-wq, wq * 1.5 - walkOffset, wq, wq * 2);
                ctx.fillRect(wq * 1.5, wq * 1.5 + walkOffset, wq, wq * 2);
                ctx.fillStyle = accent;
                ctx.fillRect(-wq * 5.2, -wq * 0.5 + walkOffset, wq * 2, wq);
                ctx.fillStyle = '#050505';
                ctx.fillRect(wq * 3.7, -wq * 1.3 + walkOffset, wq * 0.4, wq * 0.4);
                break;
                
            case 'bird':
                const bs = size / 8;
                // Body
                ctx.beginPath();
                ctx.ellipse(0, walkOffset, bs * 3, bs * 2, 0, 0, Math.PI * 2);
                ctx.fill();
                // Wings
                const wingFlap = Math.sin(this.animFrame * 0.5) * bs * 2;
                ctx.fillStyle = secondary;
                ctx.fillRect(-bs * 4, -bs - wingFlap, bs * 2, bs);
                ctx.fillRect(bs * 2, -bs - wingFlap, bs * 2, bs);
                // Eye
                ctx.fillStyle = '#000';
                ctx.fillRect(bs, -bs * 0.5 + walkOffset, bs * 0.5, bs * 0.5);
                break;
                
            case 'fish':
                const fs = size / 10;
                // Body
                ctx.beginPath();
                ctx.ellipse(0, 0, fs * 4, fs * 2, 0, 0, Math.PI * 2);
                ctx.fill();
                // Tail
                ctx.beginPath();
                ctx.moveTo(-fs * 4, 0);
                ctx.lineTo(-fs * 6, -fs * 2);
                ctx.lineTo(-fs * 6, fs * 2);
                ctx.fill();
                // Eye
                ctx.fillStyle = '#000';
                ctx.fillRect(fs * 2, -fs * 0.5, fs, fs);
                break;

            case 'serpent':
                const ss = size / 10;
                ctx.fillStyle = primary;
                for (let i = 0; i < 7; i++) {
                    const wave = Math.sin(this.animFrame * 0.25 + i) * ss * 0.6;
                    ctx.fillRect(-ss * 5 + i * ss * 1.4, wave, ss * 1.5, ss * 1.1);
                }
                ctx.fillStyle = secondary;
                ctx.fillRect(ss * 4, -ss * 0.6, ss * 2, ss * 1.7);
                ctx.fillStyle = accent;
                ctx.fillRect(ss * 5.8, -ss * 0.1, ss, ss * 0.25);
                ctx.fillStyle = '#050505';
                ctx.fillRect(ss * 4.8, -ss * 0.2, ss * 0.35, ss * 0.35);
                break;

            case 'plant':
                const pl = size / 9;
                ctx.fillStyle = '#5b3a1f';
                ctx.fillRect(-pl * 0.6, -pl, pl * 1.2, pl * 5);
                ctx.fillStyle = primary;
                ctx.beginPath();
                ctx.arc(0, -pl * 2.5 + walkOffset, pl * 3, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillStyle = secondary;
                ctx.beginPath();
                ctx.arc(-pl * 1.6, -pl * 1.7 + walkOffset, pl * 2, 0, Math.PI * 2);
                ctx.arc(pl * 1.6, -pl * 1.8 + walkOffset, pl * 2, 0, Math.PI * 2);
                ctx.fill();
                break;

            case 'blob':
                const bl = size / 2;
                ctx.beginPath();
                ctx.ellipse(0, walkOffset, bl, bl * 0.75, Math.sin(this.animFrame * 0.08) * 0.1, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillStyle = secondary;
                ctx.globalAlpha *= 0.55;
                ctx.beginPath();
                ctx.arc(-bl * 0.25, -bl * 0.2 + walkOffset, bl * 0.3, 0, Math.PI * 2);
                ctx.fill();
                ctx.globalAlpha = this.opacity;
                break;

            case 'crystal':
                const cr = size / 2;
                ctx.beginPath();
                ctx.moveTo(0, -cr);
                ctx.lineTo(cr * 0.75, -cr * 0.15);
                ctx.lineTo(cr * 0.45, cr);
                ctx.lineTo(-cr * 0.45, cr);
                ctx.lineTo(-cr * 0.75, -cr * 0.15);
                ctx.closePath();
                ctx.fill();
                ctx.fillStyle = secondary;
                ctx.beginPath();
                ctx.moveTo(0, -cr * 0.75);
                ctx.lineTo(cr * 0.25, cr * 0.6);
                ctx.lineTo(0, cr);
                ctx.fill();
                break;
                
            default:
                ctx.beginPath();
                ctx.arc(0, 0, size / 2, 0, Math.PI * 2);
                ctx.fill();
        }

        this.drawTraitOverlays(ctx, size, accent, abilities, traits, shape, walkOffset);
    }

    drawTraitOverlays(ctx, size, accent, abilities, traits, shape, walkOffset) {
        const unit = size / 10;

        if (traits.includes('horn')) {
            ctx.fillStyle = accent;
            ctx.beginPath();
            ctx.moveTo(unit * 2.5, -unit * 3 + walkOffset);
            ctx.lineTo(unit * 3.4, -unit * 6 + walkOffset);
            ctx.lineTo(unit * 4.2, -unit * 3 + walkOffset);
            ctx.fill();
        }

        if (abilities.includes('flight') && !['bird', 'winged_quadruped'].includes(shape)) {
            const flap = Math.sin(this.animFrame * 0.35) * unit;
            ctx.fillStyle = 'rgba(220, 235, 255, 0.75)';
            ctx.beginPath();
            ctx.moveTo(-unit * 2, -unit + walkOffset);
            ctx.lineTo(-unit * 6, -unit * 4 - flap);
            ctx.lineTo(-unit * 4, unit * 1.5 + walkOffset);
            ctx.fill();
            ctx.beginPath();
            ctx.moveTo(unit * 2, -unit + walkOffset);
            ctx.lineTo(unit * 6, -unit * 4 - flap);
            ctx.lineTo(unit * 4, unit * 1.5 + walkOffset);
            ctx.fill();
        }

        if (abilities.includes('fire_breath')) {
            ctx.fillStyle = '#ffb000';
            ctx.beginPath();
            ctx.moveTo(unit * 4.5, -unit + walkOffset);
            ctx.lineTo(unit * 8, -unit * 2.3 + Math.sin(this.animFrame * 0.5) * unit);
            ctx.lineTo(unit * 6.2, unit * 0.8 + walkOffset);
            ctx.fill();
        }

        if (abilities.includes('frost_aura') || abilities.includes('heal_aura') || abilities.includes('lightning_call')) {
            ctx.strokeStyle = accent;
            ctx.globalAlpha = 0.75;
            ctx.lineWidth = Math.max(1, size / 24);
            ctx.beginPath();
            ctx.arc(0, walkOffset, size * 0.62 + Math.sin(this.animFrame * 0.12) * 2, 0, Math.PI * 2);
            ctx.stroke();
            ctx.globalAlpha = this.opacity;
        }
    }

    goalEscapeTerrain(dt) {
        if (this.canOccupy(this.x, this.y)) {
            this.terrainStress = 0;
            this.brain.currentGoal = null;
            this.targetX = null;
            this.targetY = null;
            this.state = 'idle';
            return;
        }

        if (!this.targetX || !this.targetY || !this.canOccupy(this.targetX, this.targetY)) {
            const safe = this.findNearestValidPosition(500) || this.lastSafePosition;
            if (safe) {
                this.targetX = safe.x;
                this.targetY = safe.y;
            }
        }

        if (this.targetX && this.targetY) {
            this.emergencyMoveToTarget(dt);
        } else {
            this.pickValidTarget(200);
        }
    }
    
    drawParticles(ctx) {
        this.particles.forEach(p => {
            ctx.fillStyle = p.color;
            ctx.globalAlpha = p.life * this.opacity;
            ctx.fillRect(p.x - p.size/2, p.y - p.size/2, p.size, p.size);
        });
        ctx.globalAlpha = this.opacity;
    }
    
    drawGlow(ctx, zoom) {
        const size = this.getSize() * zoom;
        const glowColor = this.definition.visuals?.glowColor || this.definition.visuals?.primaryColor || '#ffffff';
        
        const gradient = ctx.createRadialGradient(0, 0, 0, 0, 0, size);
        gradient.addColorStop(0, glowColor + '44');
        gradient.addColorStop(1, glowColor + '00');
        
        ctx.fillStyle = gradient;
        ctx.beginPath();
        ctx.arc(0, 0, size, 0, Math.PI * 2);
        ctx.fill();
    }
    
    getSize() {
        const sizeMap = {
            tiny: 4, small: 8, medium: 12, large: 16, huge: 24, massive: 32
        };
        return sizeMap[this.definition.visuals?.size] || 12;
    }

    drawTribeIndicator(ctx, zoom) {
        const tribe = getTribe(this.tribe);
        if (!tribe) return;
        
        const size = this.getSize() * zoom;
        const color = tribe.color || '#ffffff';
        
        ctx.strokeStyle = color;
        ctx.lineWidth = 2;
        ctx.beginPath();
        // Draw a broken circle (dashed)
        ctx.setLineDash([4, 2]);
        ctx.arc(0, 0, size * 0.8, 0, Math.PI * 2);
        ctx.stroke();
        ctx.setLineDash([]);
        
        // Draw small flag if leader
        if (tribe.leader === this.uid) {
            ctx.fillStyle = color;
            ctx.beginPath();
            ctx.moveTo(size/2, -size);
            ctx.lineTo(size/2 + 6, -size - 3);
            ctx.lineTo(size/2, -size - 6);
            ctx.fill();
            ctx.fillRect(size/2, -size, 1, -8);
        }
    }
}

// =====================================================
// TRIBE/COMMUNITY SYSTEM
// =====================================================
let tribes = [];
let settlements = [];

class Tribe {
    constructor(founder) {
        this.id = 'tribe_' + Math.random().toString(36).substr(2, 9);
        this.name = this.generateName();
        this.founder = founder.uid;
        this.leader = founder.uid;
        this.members = [founder.uid];
        this.settlements = [];
        this.createdAt = dayCount;
        this.resources = {
            food: 10,
            wood: 0,
            stone: 0,
            gold: 0
        };
        this.reputation = 50; // 0-100, affects diplomacy
        this.color = this.generateColor();
        
        // Diplomacy system - relations with other tribes
        this.relations = {}; // tribeId -> { status: 'neutral'|'ally'|'war', value: 0-100 }
        
        // Military
        this.warriors = [];
        this.atWar = []; // List of tribe IDs we're at war with
        
        // Technology/Development level
        this.developmentLevel = 1;
        this.knowledge = [];
        this.canBuild = founder.technology?.canBuild || founder.stats?.intelligence >= 8;
        
        // Add this tribe to founder
        founder.tribe = this.id;
        
        console.log(`New tribe "${this.name}" founded by ${founder.id}`);
    }
    
    generateName() {
        const prefixes = ['Kuzey', 'Güney', 'Doğu', 'Batı', 'Orta', 'Büyük', 'Küçük', 'Eski', 'Yeni', 'Demir', 'Altın', 'Gümüş'];
        const suffixes = ['Halk', 'Klan', 'Aile', 'Kabile', 'Topluluk', 'Birlik', 'İmparatorluk', 'Krallık', 'Lig'];
        return prefixes[Math.floor(Math.random() * prefixes.length)] + ' ' + 
               suffixes[Math.floor(Math.random() * suffixes.length)];
    }
    
    generateColor() {
        const colors = ['#e74c3c', '#3498db', '#2ecc71', '#f39c12', '#9b59b6', '#1abc9c', '#e67e22', '#c0392b', '#2980b9'];
        return colors[Math.floor(Math.random() * colors.length)];
    }
    
    // Get military strength
    getMilitaryStrength() {
        let strength = 0;
        for (const uid of this.members) {
            const member = entities.find(e => e.uid === uid && !e.dead);
            if (member && member.age > member.stats.matureAge) {
                strength += member.stats.strength;
            }
        }
        return strength;
    }
    
    // Get relation with another tribe
    getRelation(otherTribeId) {
        if (!this.relations[otherTribeId]) {
            this.relations[otherTribeId] = { status: 'neutral', value: 50 };
        }
        return this.relations[otherTribeId];
    }
    
    // Modify relation
    modifyRelation(otherTribeId, amount) {
        const relation = this.getRelation(otherTribeId);
        relation.value = Math.max(0, Math.min(100, relation.value + amount));
        
        // Update status based on value
        if (relation.value < 20) {
            if (relation.status !== 'war') {
                this.declareWar(otherTribeId);
            }
        } else if (relation.value > 80) {
            relation.status = 'ally';
        } else {
            if (relation.status === 'war' && relation.value > 40) {
                this.makePeace(otherTribeId);
            } else if (relation.status !== 'war') {
                relation.status = 'neutral';
            }
        }
    }
    
    // Declare war
    declareWar(otherTribeId) {
        const relation = this.getRelation(otherTribeId);
        relation.status = 'war';
        relation.value = 0;
        
        if (!this.atWar.includes(otherTribeId)) {
            this.atWar.push(otherTribeId);
        }
        
        const otherTribe = getTribe(otherTribeId);
        if (otherTribe) {
            otherTribe.relations[this.id] = { status: 'war', value: 0 };
            if (!otherTribe.atWar.includes(this.id)) {
                otherTribe.atWar.push(this.id);
            }
            console.log(`⚔️ WAR! ${this.name} declared war on ${otherTribe.name}!`);
        }
    }
    
    // Make peace
    makePeace(otherTribeId) {
        const relation = this.getRelation(otherTribeId);
        relation.status = 'neutral';
        relation.value = 50;
        
        this.atWar = this.atWar.filter(id => id !== otherTribeId);
        
        const otherTribe = getTribe(otherTribeId);
        if (otherTribe) {
            otherTribe.relations[this.id] = { status: 'neutral', value: 50 };
            otherTribe.atWar = otherTribe.atWar.filter(id => id !== this.id);
            console.log(`🕊️ PEACE! ${this.name} and ${otherTribe.name} made peace!`);
        }
    }
    
    // Check if at war with a tribe
    isAtWarWith(tribeId) {
        return this.atWar.includes(tribeId);
    }
    
    // Check if allied with a tribe
    isAlliedWith(tribeId) {
        const relation = this.getRelation(tribeId);
        return relation.status === 'ally';
    }
    
    addMember(entity) {
        if (!this.members.includes(entity.uid)) {
            this.members.push(entity.uid);
            entity.tribe = this.id;
            this.knowledge = uniqueArray(this.knowledge, entity.technology?.skills, entity.brain?.memory?.learnedSkills);
            if (entity.technology?.canBuild || entity.stats?.intelligence >= 8) this.canBuild = true;
            console.log(`${entity.id} joined tribe "${this.name}"`);
        }
    }
    
    removeMember(entityUid) {
        const index = this.members.indexOf(entityUid);
        if (index > -1) {
            this.members.splice(index, 1);
            // If leader left, elect new one
            if (this.leader === entityUid && this.members.length > 0) {
                this.electNewLeader();
            }
        }
    }
    
    electNewLeader() {
        // Simple: oldest member becomes leader
        let oldestAge = 0;
        let newLeader = null;
        
        for (const uid of this.members) {
            const member = entities.find(e => e.uid === uid);
            if (member && member.age > oldestAge) {
                oldestAge = member.age;
                newLeader = member;
            }
        }
        
        if (newLeader) {
            this.leader = newLeader.uid;
            console.log(`${newLeader.id} is now leader of "${this.name}"`);
        }
    }
    
    getMemberCount() {
        return this.members.filter(uid => 
            entities.some(e => e.uid === uid && !e.dead)
        ).length;
    }
    
    getLeader() {
        return entities.find(e => e.uid === this.leader);
    }
    
    update(dt) {
        // Clean up dead members
        this.members = this.members.filter(uid => 
            entities.some(e => e.uid === uid && !e.dead)
        );
        
        // Tribe dies if no members
        if (this.members.length === 0) {
            console.log(`💀 Tribe "${this.name}" has fallen!`);
            return false;
        }
        
        // Consume food for members
        const consumption = this.members.length * dt * 0.00001;
        this.resources.food -= consumption;
        
        // If enough members, consider building settlement
        if (this.members.length >= 3 && this.settlements.length === 0) {
            this.checkBuildSettlement();
        }
        
        // Check for encounters with other tribes
        this.checkTribeEncounters();
        
        // Development based on resources
        if (this.resources.wood >= 20 && this.resources.stone >= 10 && this.developmentLevel < 2) {
            this.developmentLevel = 2;
            console.log(`📈 ${this.name} advanced to Development Level 2!`);
        }
        
        return true;
    }
    
    checkTribeEncounters() {
        // Only check occasionally
        if (Math.random() > 0.01) return;
        
        const leader = this.getLeader();
        if (!leader) return;
        
        // Find other tribes' members nearby
        for (const tribe of tribes) {
            if (tribe.id === this.id) continue;
            
            // Check if any of their members are near any of our members
            for (const ourUid of this.members) {
                const ourMember = entities.find(e => e.uid === ourUid && !e.dead);
                if (!ourMember) continue;
                
                for (const theirUid of tribe.members) {
                    const theirMember = entities.find(e => e.uid === theirUid && !e.dead);
                    if (!theirMember) continue;
                    
                    const distance = ourMember.distanceTo(theirMember);
                    
                    if (distance < 50) {
                        // Encounter!
                        this.handleEncounter(tribe, ourMember, theirMember);
                        return; // One encounter per update
                    }
                }
            }
        }
    }
    
    handleEncounter(otherTribe, ourMember, theirMember) {
        const relation = this.getRelation(otherTribe.id);
        
        if (relation.status === 'war') {
            // Fight!
            if (Math.random() < 0.3) {
                ourMember.attack(theirMember);
            }
        } else if (relation.status === 'neutral') {
            // Random chance to improve or worsen relations
            const change = (Math.random() - 0.5) * 10;
            this.modifyRelation(otherTribe.id, change);
            
            // Territory dispute if both have settlements
            if (this.settlements.length > 0 && otherTribe.settlements.length > 0) {
                // Check if settlements are close
                for (const ourSettId of this.settlements) {
                    const ourSett = getSettlement(ourSettId);
                    for (const theirSettId of otherTribe.settlements) {
                        const theirSett = getSettlement(theirSettId);
                        if (ourSett && theirSett) {
                            const dx = ourSett.x - theirSett.x;
                            const dy = ourSett.y - theirSett.y;
                            const dist = Math.sqrt(dx * dx + dy * dy);
                            
                            if (dist < 200) {
                                // Territory conflict!
                                this.modifyRelation(otherTribe.id, -20);
                                console.log(`⚡ Territory tension between ${this.name} and ${otherTribe.name}!`);
                            }
                        }
                    }
                }
            }
        } else if (relation.status === 'ally') {
            // Trade resources
            if (Math.random() < 0.1 && this.resources.food > 5 && otherTribe.resources.wood > 5) {
                this.resources.food -= 2;
                this.resources.wood += 2;
                otherTribe.resources.food += 2;
                otherTribe.resources.wood -= 2;
                console.log(`🤝 Trade between ${this.name} and ${otherTribe.name}!`);
            }
        }
    }
    
    checkBuildSettlement() {
        // Find leader position
        const leader = this.getLeader();
        if (!leader) return;

        const builders = this.members
            .map(uid => entities.find(e => e.uid === uid && !e.dead))
            .filter(member => member && (member.technology?.canBuild || member.stats?.intelligence >= 8 || member.id === 'human'));

        if (builders.length === 0 && !this.canBuild) return;
        
        // Check if resources are enough
        if (this.resources.wood >= 5 || Math.random() < 0.001) {
            this.buildSettlement(leader.x, leader.y);
        }
    }
    
    buildSettlement(x, y) {
        const settlement = new Settlement(this, x, y);
        this.settlements.push(settlement.id);
        settlements.push(settlement);
        if (this.knowledge?.includes('farming')) {
            settlement.createBuilding('farm', x + 35, y + 20);
        }
        if (this.knowledge?.includes('fire')) {
            settlement.createBuilding('campfire', x - 30, y + 15);
        }
        console.log(`Tribe "${this.name}" built a settlement!`);
    }
}

class Settlement {
    constructor(tribe, x, y) {
        this.id = 'settlement_' + Math.random().toString(36).substr(2, 9);
        this.tribe = tribe.id;
        this.x = x;
        this.y = y;
        this.name = this.generateName();
        this.buildings = ['hut']; // Start with 1 hut
        this.level = 1; // 1=camp, 2=village, 3=town, 4=city
        this.createdAt = dayCount;
        this.population = 0;
        
        // Create a house entity at this location
        this.createBuilding('house', x, y);
        
        console.log(`Settlement "${this.name}" established!`);
    }
    
    generateName() {
        const names = ['Yenişehir', 'Tepeköy', 'Nehirkenar', 'Ormaneli', 'Kuzeyada', 
                       'Taşova', 'Yeşilvadi', 'Gündoğan', 'Aydınlar', 'Bozkır'];
        return names[Math.floor(Math.random() * names.length)];
    }
    
    createBuilding(type, x, y) {
        const names = {
            house: 'Ev',
            farm: 'Tarla',
            campfire: 'Ates Alani',
            market: 'Pazar',
            mine: 'Maden',
            windmill: 'Degirmen',
            temple: 'Tapinak'
        };

        const houseDef = {
            id: type || 'house',
            name: names[type] || names.house,
            category: 'structure',
            behavior: { type: 'stationary' },
            visuals: { size: type === 'campfire' ? 'small' : 'large', bodyPlan: type || 'house' }
        };
        
        const building = new Entity(houseDef, x + (Math.random() - 0.5) * 30, y + (Math.random() - 0.5) * 30);
        building.settlement = this.id;
        entities.push(building);
        this.buildings.push(building.uid);
    }
    
    getLevelName() {
        const names = ['Kamp', 'Köy', 'Kasaba', 'Şehir', 'Başkent'];
        return names[this.level - 1] || 'Yerleşim';
    }
    
    update(dt) {
        // Count population - all tribe members near settlement OR all tribe members total
        const tribe = getTribe(this.tribe);
        if (tribe) {
            // Count tribe members near settlement
            const nearbyCount = entities.filter(e => 
                e.isCreature && !e.dead && e.tribe === this.tribe &&
                this.distanceTo(e) < 200
            ).length;
            
            // Use tribe member count if no one is nearby yet
            this.population = nearbyCount > 0 ? nearbyCount : tribe.getMemberCount();
            
            // =====================================================
            // BUILDING RESOURCE PRODUCTION
            // =====================================================
            // Find all buildings belonging to this settlement
            const buildingEntities = entities.filter(e => 
                e.settlement === this.id && !e.dead
            );
            
            // Calculate resource production based on building types
            const productionRate = dt * 0.0001; // Base rate per frame
            
            buildingEntities.forEach(building => {
                switch(building.id) {
                    case 'farm':
                        tribe.resources.food += productionRate * 3;
                        break;
                    case 'market':
                        tribe.resources.gold += productionRate * 1;
                        break;
                    case 'mine':
                        tribe.resources.stone += productionRate * 2;
                        tribe.resources.gold += productionRate * 0.5;
                        break;
                    case 'windmill':
                        tribe.resources.food += productionRate * 2;
                        break;
                    case 'temple':
                        // Morale boost - affects reproduction rate
                        tribe.moraleBonus = (tribe.moraleBonus || 0) + 0.1;
                        break;
                    case 'campfire':
                        tribe.knowledge = uniqueArray(tribe.knowledge, 'fire');
                        tribe.resources.food += productionRate * 0.5;
                        break;
                }
            });
        } else {
            this.population = entities.filter(e => 
                e.isCreature && !e.dead && e.tribe === this.tribe
            ).length;
        }
        
        // Level up based on population
        if (this.population >= 10 && this.level < 2) {
            this.level = 2;
            console.log(`🏘️ ${this.name} became a village!`);
        } else if (this.population >= 25 && this.level < 3) {
            this.level = 3;
            console.log(`🏙️ ${this.name} became a town!`);
        } else if (this.population >= 50 && this.level < 4) {
            this.level = 4;
            console.log(`🏰 ${this.name} became a city!`);
        }
        
        return true;
    }
    
    distanceTo(entity) {
        const dx = entity.x - this.x;
        const dy = entity.y - this.y;
        return Math.sqrt(dx * dx + dy * dy);
    }
}

// Update tribes and settlements
function updateCommunities(dt) {
    if (timeSpeed === 0) return;
    
    const adjustedDt = dt * timeSpeed;
    
    tribes = tribes.filter(t => t.update(adjustedDt));
    settlements.forEach(s => s.update(adjustedDt));
    
    // Check for new tribe formation
    checkTribeFormation();
}

// Check if entities should form tribes
function checkTribeFormation() {
    // Only check occasionally
    if (Math.random() > 0.01) return;
    
    // Find intelligent social creatures without tribe
    const loneCr = entities.filter(e => 
        e.isCreature && 
        !e.dead && 
        !e.tribe &&
        e.age > e.stats.matureAge &&
        (e.id === 'human' || e.stats.intelligence >= 6 || e.technology?.canBuild || e.technology?.skills?.length > 0)
    );
    
    for (const entity of loneCr) {
        // Find nearby same-species without tribe
        const nearby = entities.filter(e => 
            e !== entity &&
            e.isCreature &&
            !e.dead &&
            e.id === entity.id &&
            !e.tribe &&
            e.age > e.stats.matureAge &&
            entity.distanceTo(e) < 50
        );
        
        if (nearby.length >= 2) {
            // Form a tribe!
            const tribe = new Tribe(entity);
            nearby.slice(0, 4).forEach(e => tribe.addMember(e));
            tribes.push(tribe);
            break; // Only one tribe per check
        }
    }
}

// Get tribe by ID
function getTribe(tribeId) {
    return tribes.find(t => t.id === tribeId);
}

// Get settlement by ID
function getSettlement(settlementId) {
    return settlements.find(s => s.id === settlementId);
}

// Render tribe territories and settlement info
function renderCommunityInfo() {
    // Render settlement markers
    for (const settlement of settlements) {
        const screenX = settlement.x * camera.zoom - camera.x;
        const screenY = settlement.y * camera.zoom - camera.y;
        
        // Skip if off screen
        if (screenX < -100 || screenX > canvas.width + 100 ||
            screenY < -100 || screenY > canvas.height + 100) continue;
        
        const tribe = getTribe(settlement.tribe);
        if (!tribe) continue;
        
        // Draw settlement name and level
        ctx.save();
        ctx.font = '10px Inter, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillStyle = 'rgba(0,0,0,0.7)';
        ctx.fillRect(screenX - 40, screenY - 35, 80, 20);
        ctx.fillStyle = tribe.color;
        ctx.fillText(`${settlement.name}`, screenX, screenY - 25);
        ctx.fillStyle = '#aaa';
        ctx.font = '8px Inter, sans-serif';
        ctx.fillText(`${settlement.getLevelName()} • Pop: ${settlement.population}`, screenX, screenY - 15);
        ctx.restore();
    }
}

// =====================================================
// AI COMMAND SYSTEM
// =====================================================
function hasMeaningfulPatch(patch) {
    if (!patch || typeof patch !== 'object') return false;
    return Object.values(patch).some(value => {
        if (value === null || value === undefined) return false;
        if (Array.isArray(value)) return value.length > 0;
        if (typeof value === 'object') return Object.keys(value).length > 0;
        return true;
    });
}

function entityMatchesSpecies(entity, species) {
    const key = normalizeEntityTarget(species);
    if (!key) return false;
    if (['all', 'everyone', 'nearby'].includes(key)) return true;
    return entity.uid === key ||
        entity.id === key ||
        normalizeTextKey(entity.definition?.id) === key ||
        normalizeTextKey(entity.definition?.name) === key;
}

function buildPatchFromCommandResult(result, action = 'modify') {
    const patch = {};

    if (result.stats && typeof result.stats === 'object') {
        patch.stats = { ...result.stats };
    }

    if (result.abilities) patch.abilities = asArray(result.abilities);
    if (result.traits) patch.traits = asArray(result.traits);
    if (result.habitat) patch.habitat = asArray(result.habitat);
    if (result.diet) patch.diet = result.diet;
    if (result.bodyPlan) patch.bodyPlan = result.bodyPlan;
    if (result.components) patch.components = asArray(result.components);
    if (result.visuals) patch.visuals = { ...result.visuals };
    if (result.behavior) patch.behavior = { ...result.behavior };

    const technology = { ...(result.technology || {}) };
    const tools = uniqueArray(result.tools, result.tool, technology.tools);
    const skills = uniqueArray(result.skills, result.skill, result.knowledge, technology.skills, technology.knowledge, technology.learnedSkills);
    if (tools.length > 0) technology.tools = tools;
    if (skills.length > 0) technology.skills = skills;

    if (action === 'teach') {
        patch.stats = { ...(patch.stats || {}) };
        patch.stats.intelligence = Math.max(Number(patch.stats.intelligence || 0), 6);
        if (Object.keys(technology).length === 0) {
            technology.level = 1;
        }
    }

    if (Object.keys(technology).length > 0) {
        patch.technology = technology;
    }

    return patch;
}

function ensureTechnology(entity) {
    if (!entity.technology) {
        entity.technology = {
            level: 0,
            experience: 0,
            tools: [],
            inventedTools: [],
            canUseFire: false,
            canBuild: false,
            skills: []
        };
    }
    entity.technology.tools = entity.technology.tools || [];
    entity.technology.inventedTools = entity.technology.inventedTools || [];
    entity.technology.skills = entity.technology.skills || [];
    return entity.technology;
}

function applyTechnologyPatch(entity, technology = {}) {
    const tech = ensureTechnology(entity);
    if (typeof technology.level === 'number') tech.level = Math.max(tech.level || 0, technology.level);
    if (typeof technology.experience === 'number') tech.experience = Math.max(tech.experience || 0, technology.experience);
    if (technology.canUseFire !== undefined) tech.canUseFire = !!technology.canUseFire;
    if (technology.canBuild !== undefined) tech.canBuild = !!technology.canBuild;

    const tools = uniqueArray(technology.tools, technology.tool);
    tools.forEach(tool => {
        if (!tech.tools.includes(tool)) tech.tools.push(tool);
        if (!tech.inventedTools.includes(tool)) tech.inventedTools.push(tool);
    });

    const skills = uniqueArray(technology.skills, technology.skill, technology.knowledge, technology.learnedSkills);
    skills.forEach(skill => {
        if (!tech.skills.includes(skill)) tech.skills.push(skill);
        if (entity.brain?.memory?.learnedSkills && !entity.brain.memory.learnedSkills.includes(skill)) {
            entity.brain.memory.learnedSkills.push(skill);
        }
    });

    const fireTools = tools.some(tool => ['fire', 'fire_mastery', 'torch', 'campfire'].includes(normalizeTextKey(tool)));
    const buildSkills = skills.some(skill => ['building', 'farming', 'architecture', 'toolmaking'].includes(normalizeTextKey(skill)));
    if (fireTools || skills.some(skill => normalizeTextKey(skill) === 'fire')) tech.canUseFire = true;
    if (buildSkills || tech.level >= 2) tech.canBuild = true;

    const tribe = getTribe(entity.tribe);
    if (tribe) {
        tribe.knowledge = uniqueArray(tribe.knowledge, skills);
        if (tech.canBuild) tribe.canBuild = true;
        if (tech.canUseFire) tribe.knowledge = uniqueArray(tribe.knowledge, 'fire');
    }
}

function applyPatchToEntity(entity, patch, action = 'modify') {
    if (!entity || entity.dead || !hasMeaningfulPatch(patch)) return;

    entity.definition = mergeBlueprint(entity.definition || { id: entity.id }, patch);

    if (patch.stats && typeof patch.stats === 'object') {
        Object.entries(patch.stats).forEach(([key, value]) => {
            if (typeof value !== 'number') return;
            entity.stats[key] = action === 'curse'
                ? Math.max(0, (entity.stats[key] || 0) - Math.abs(value))
                : Math.max(0, value);
        });
    }

    if (patch.abilities) {
        const abilities = asArray(patch.abilities);
        entity.abilities = action === 'curse'
            ? entity.abilities.filter(ability => !abilities.includes(ability))
            : uniqueArray(entity.abilities, abilities);
        entity.stats.abilities = entity.abilities;
    }

    if (patch.traits) {
        entity.traits = action === 'curse'
            ? entity.traits.filter(trait => !asArray(patch.traits).includes(trait))
            : uniqueArray(entity.traits, patch.traits);
    }

    if (patch.habitat) {
        entity.habitat = uniqueArray(patch.habitat);
        entity.stats.habitat = entity.habitat;
    }

    if (patch.diet) {
        entity.diet = patch.diet;
        entity.stats.diet = patch.diet;
    }

    if (patch.bodyPlan) {
        entity.bodyPlan = patch.bodyPlan;
    }

    if (patch.behavior?.speed) {
        entity.speed = patch.behavior.speed;
    }

    if (patch.technology) {
        applyTechnologyPatch(entity, patch.technology);
    }

    entity.definition.abilities = entity.abilities;
    entity.definition.traits = entity.traits;
    entity.definition.habitat = entity.habitat;
    entity.definition.diet = entity.diet;
    entity.definition.bodyPlan = entity.bodyPlan;
    entity.definition.stats = { ...(entity.definition.stats || {}), ...(entity.stats || {}) };
    entity.definition.visuals = {
        ...(entity.definition.visuals || {}),
        abilities: entity.abilities,
        traits: entity.traits,
        bodyPlan: entity.bodyPlan
    };

    entity.stats.flying = !!(entity.abilities.includes('flight') || entity.habitat.includes('air'));
    entity.stats.aquatic = !!entity.habitat.includes('water');
    entity.stats.amphibious = !!(entity.habitat.includes('water') && entity.habitat.includes('land'));

    if (entity.stats.health && entity.maxHealth !== entity.stats.health) {
        const previousMax = entity.maxHealth || entity.stats.health;
        entity.maxHealth = entity.stats.health;
        if (entity.stats.health > previousMax) {
            entity.health = Math.min(entity.maxHealth, (entity.health || 0) + (entity.stats.health - previousMax));
        } else {
            entity.health = Math.min(entity.health, entity.maxHealth);
        }
    }
}

function applySpeciesPatch(target, patch, options = {}) {
    const key = normalizeEntityTarget(target);
    if (!key || ['all', 'everyone', 'nearby', 'selected'].includes(key) || !hasMeaningfulPatch(patch)) return null;

    const existing = speciesRegistry[key]?.definition || entityCache[key] || { id: key, name: key, category: 'creature' };
    const merged = compactBlueprintDefinition(mergeBlueprint(existing, { ...patch, id: key }));
    const godPatches = speciesRegistry[key]?.godPatches || [];

    godPatches.push({
        action: options.action || 'modify',
        patch: clonePlain(patch),
        dayCount,
        gameTime,
        createdAt: Date.now()
    });

    speciesRegistry[key] = {
        id: key,
        definition: merged,
        godPatches,
        updatedAt: Date.now()
    };
    entityCache[key] = mergeBlueprint(entityCache[key] || {}, merged);

    if (options.applyExisting) {
        entities
            .filter(entity => entityMatchesSpecies(entity, key))
            .forEach(entity => applyPatchToEntity(entity, patch, options.action || 'modify'));
    }

    return speciesRegistry[key];
}

function addWorldRule(rule) {
    if (!rule?.type) return null;

    const normalizedRule = {
        id: rule.id || 'rule_' + Date.now() + '_' + Math.random().toString(36).substr(2, 5),
        type: normalizeTextKey(rule.type),
        source: rule.source ? normalizeEntityTarget(rule.source) : null,
        target: rule.target ? normalizeEntityTarget(rule.target) : null,
        biomes: rule.biomes ? asArray(rule.biomes).map(normalizeBiomeName) : (rule.biome ? [normalizeBiomeName(rule.biome)] : []),
        strength: Number(rule.strength || 1),
        description: rule.description || '',
        createdAt: Date.now()
    };

    const duplicate = worldRules.find(existing =>
        existing.type === normalizedRule.type &&
        existing.source === normalizedRule.source &&
        existing.target === normalizedRule.target &&
        JSON.stringify(existing.biomes || []) === JSON.stringify(normalizedRule.biomes || [])
    );

    if (duplicate) {
        duplicate.strength = Math.max(duplicate.strength || 1, normalizedRule.strength);
        duplicate.updatedAt = Date.now();
        return duplicate;
    }

    worldRules.push(normalizedRule);
    return normalizedRule;
}

function buildWorldRuleFromResult(result) {
    const relation = normalizeTextKey(result.relation || result.ruleType || result.type || 'hostile_to');
    const rawSource = result.source || result.from || result.entity || result.species || result.ruleSource || null;
    const rawTarget = result.targetEntity || result.to || result.object || result.enemy || result.prey || result.ruleTarget || null;
    const source = normalizeEntityTarget(rawSource || result.target);
    const target = normalizeEntityTarget(rawTarget || (rawSource ? result.target : null));

    if (['forbidden_biome', 'avoid_biome', 'preferred_biome', 'safe_biome'].includes(relation)) {
        return {
            type: relation,
            source,
            biomes: asArray(result.biomes || result.biome || result.terrain),
            strength: result.strength || 1,
            description: result.message || ''
        };
    }

    if (!source || !target || source === target) return null;

    return {
        type: relation,
        source,
        target,
        strength: result.strength || 1,
        description: result.message || ''
    };
}

function applyWorldRulesToEntity(entity, dt) {
    if (!entity?.isCreature || entity.dead) return;

    entity.rememberRuleBiomes?.();
    const biome = getBiomeAt(entity.x, entity.y);

    if (entity.isBiomeForbiddenByGod?.(biome)) {
        entity.brain.currentGoal = 'escape_terrain';
        entity.brain.goalTarget = { x: entity.x, y: entity.y, reason: 'god_rule', biome };
        entity.godRuleStress = (entity.godRuleStress || 0) + dt;
        entity.terrainDamageCooldown -= dt;
        if (entity.godRuleStress > 1500 && entity.terrainDamageCooldown <= 0) {
            entity.takeDamage(2);
            entity.terrainDamageCooldown = 1400;
        }
    } else {
        entity.godRuleStress = Math.max(0, (entity.godRuleStress || 0) - dt);
    }
}

function handleDisasterAction(result, context) {
    const center = resolveCommandPosition(result.position || 'cursor', context);
    const radius = result.radius || 120;
    const type = normalizeTextKey(result.disaster || result.effect || result.type || 'burn');

    if (['fire', 'firestorm', 'burn'].includes(type)) {
        applyTerrainEffect(center.x, center.y, radius, 'burn');
    } else if (['frost', 'freeze', 'ice'].includes(type)) {
        applyTerrainEffect(center.x, center.y, radius, 'freeze');
    }

    entities.forEach(entity => {
        if (entity.dead || Math.hypot(entity.x - center.x, entity.y - center.y) > radius) return;
        if (['fire', 'firestorm', 'burn'].includes(type)) entity.takeDamage(result.damage || 18);
        if (['frost', 'freeze', 'ice'].includes(type)) entity.statusEffects.slowed = { time: 6000, multiplier: 0.45 };
        if (['plague', 'poison'].includes(type)) entity.statusEffects.poisoned = { time: 8000, damage: result.damage || 2 };
    });

    return true;
}

function commandHasAny(text, terms) {
    return terms.some(term => text.includes(term));
}

function findAllSpeciesInCommand(text) {
    const aliases = [
        ['monkey', ['maymun', 'maymunlar', 'maymunlari', 'maymunlara', 'monkey']],
        ['human', ['insan', 'insanlar', 'insanlari', 'insanlara', 'human']],
        ['wolf', ['kurt', 'kurtlar', 'wolf']],
        ['lion', ['aslan', 'aslanlar', 'lion']],
        ['bird', ['kus', 'kuslar', 'bird']],
        ['fish', ['balik', 'baliklar', 'fish']],
        ['cow', ['inek', 'inekler', 'cow']],
        ['chicken', ['tavuk', 'tavuklar', 'chicken']],
        ['sheep', ['koyun', 'koyunlar', 'sheep']],
        ['bear', ['ayi', 'ayilar', 'bear']],
        ['elephant', ['fil', 'filler', 'elephant']],
        ['rabbit', ['tavsan', 'tavsanlar', 'rabbit']],
        ['snake', ['yilan', 'yilanlar', 'snake']],
        ['deer', ['geyik', 'geyikler', 'deer']],
        ['dragon', ['ejderha', 'ejderhalar', 'dragon']]
    ];

    const found = [];
    aliases.forEach(([id, words]) => {
        if (words.some(word => text.includes(word)) && !found.includes(id)) found.push(id);
    });
    return found;
}

function findSpeciesInCommand(text) {
    return findAllSpeciesInCommand(text)[0] || null;
}

function findBiomeInCommand(text) {
    const biomeMap = [
        { biome: 'FOREST', terms: ['orman', 'agac'] },
        { biome: 'JUNGLE', terms: ['jungle', 'yagmur ormani'] },
        { biome: 'SHALLOW', terms: ['su', 'gol', 'nehir'] },
        { biome: 'OCEAN', terms: ['deniz', 'okyanus'] },
        { biome: 'DESERT', terms: ['col', 'kum'] },
        { biome: 'SNOW', terms: ['kar', 'buz'] },
        { biome: 'MOUNTAIN', terms: ['dag', 'kaya'] },
        { biome: 'GRASS', terms: ['cayir', 'otlak', 'yesil'] }
    ];

    return biomeMap.find(entry => commandHasAny(text, entry.terms))?.biome || null;
}

function buildLocalTeachResult(text, target) {
    const result = {
        action: 'teach',
        target,
        technology: { level: 1, tools: [], skills: [] },
        message: 'Bilgi ture ogretildi.'
    };

    if (commandHasAny(text, ['ates', 'kamp atesi'])) {
        result.technology.tools.push('fire_mastery', 'torch');
        result.technology.skills.push('fire');
        result.technology.canUseFire = true;
    }

    if (commandHasAny(text, ['alet', 'silah', 'mizrak', 'balta'])) {
        result.technology.tools.push('stone_axe', 'wooden_spear');
        result.technology.skills.push('toolmaking');
    }

    if (commandHasAny(text, ['tarim', 'ciftcilik', 'ekip bic', 'farm'])) {
        result.technology.level = 2;
        result.technology.tools.push('hoe');
        result.technology.skills.push('farming');
        result.technology.canBuild = true;
    }

    if (commandHasAny(text, ['insaat', 'ev', 'yerlesim', 'sehir', 'medeniyet'])) {
        result.technology.level = Math.max(result.technology.level, 2);
        result.technology.skills.push('building', 'architecture');
        result.technology.canBuild = true;
    }

    if (commandHasAny(text, ['dil', 'konus', 'iletisim'])) {
        result.technology.skills.push('language');
        result.stats = { intelligence: 7 };
    }

    if (commandHasAny(text, ['ucmayi', 'ucmayi ogret', 'ucsun'])) {
        result.abilities = ['flight'];
        result.habitat = ['air', 'land'];
    }

    result.technology.tools = uniqueArray(result.technology.tools);
    result.technology.skills = uniqueArray(result.technology.skills);
    return result;
}

function tryLocalGodCommand(command, context) {
    const text = normalizeCommandText(command);
    if (!text) return null;

    const biome = findBiomeInCommand(text);
    if (biome && commandHasAny(text, ['burayi', 'burasini', 'bolgeyi', 'araziyi', 'dunyayi', 'yap', 'donustur'])) {
        handleAIWorldAction({ action: 'terraform', biome, radius: 120, position: 'cursor' }, context);
        return { message: 'Biyom donusturuldu.' };
    }

    const species = findAllSpeciesInCommand(text);
    if (species.length >= 2 && commandHasAny(text, ['dusman', 'savas', 'saldir', 'avlasin', 'avci'])) {
        const relation = commandHasAny(text, ['avlasin', 'avci']) ? 'predator_of' : 'hostile_to';
        handleAIWorldAction({ action: 'relation', relation, source: species[0], targetEntity: species[1] }, context);
        return { message: 'Turler arasi iliski kurali yazildi.' };
    }

    const target = species[0];
    if (!target) return null;

    if (commandHasAny(text, ['suda kalmasin', 'suda kalmasinin', 'suda durmasin', 'suda yasayamasin', 'sudan kacsin', 'suya girmesin'])) {
        handleAIWorldAction({
            action: 'rule_create',
            relation: 'forbidden_biome',
            source: target,
            biomes: ['SHALLOW', 'OCEAN', 'DEEP_OCEAN'],
            message: `${target} sudan kacar.`
        }, context);
        return { message: 'Tur icin yasak biyom kurali yazildi.' };
    }

    if (commandHasAny(text, ['suda yasasin', 'denizde yasasin', 'su canlisi yap'])) {
        const result = { action: 'evolve', target, habitat: ['water', 'land'], stats: { amphibious: 1 }, traits: ['amphibious'], message: 'Tur suya uyumlandi.' };
        handleAIWorldAction(result, context);
        return { message: result.message };
    }

    if (commandHasAny(text, ['ogret', 'ogren'])) {
        const result = buildLocalTeachResult(text, target);
        handleAIWorldAction(result, context);
        return { message: result.message };
    }

    const result = { action: 'modify', target, stats: {}, abilities: [], traits: [], message: 'Tur degistirildi.' };

    if (commandHasAny(text, ['zeki', 'akilli', 'bilincli'])) {
        result.stats.intelligence = 9;
        result.traits.push('sentient', 'quick_learner');
        result.technology = { level: 1, tools: ['stone_axe'], skills: ['toolmaking'] };
    }

    if (commandHasAny(text, ['guclu', 'kuvvetli', 'dev gibi'])) {
        result.stats.strength = 10;
        result.stats.health = 140;
        result.traits.push('powerful');
    }

    if (commandHasAny(text, ['hizli', 'cevik'])) {
        result.stats.speed = 2.5;
        result.traits.push('swift');
    }

    if (commandHasAny(text, ['ucsun', 'ucabilsin', 'kanat'])) {
        result.abilities.push('flight');
        result.traits.push('wings');
        result.habitat = ['air', 'land'];
    }

    if (commandHasAny(text, ['ates puskursun', 'ates nefesi', 'alev'])) {
        result.abilities.push('fire_breath');
        result.traits.push('fire_affinity');
    }

    result.abilities = uniqueArray(result.abilities);
    result.traits = uniqueArray(result.traits);

    if (Object.keys(result.stats).length || result.abilities.length || result.traits.length || result.habitat || result.technology) {
        handleAIWorldAction(result, context);
        return { message: result.message };
    }

    return null;
}

async function processAICommand(command) {
    if (isProcessingCommand || !command.trim()) return;
    
    isProcessingCommand = true;
    const responseDiv = document.getElementById('aiResponse');
    const icon = document.getElementById('aiIcon');
    
    // Show loading state
    icon.setAttribute('name', 'hourglass-outline');
    responseDiv.textContent = 'Düşünüyor...';
    responseDiv.classList.add('visible');
    
    try {
        // Get cursor position for context
        const context = {
            cursorX: (camera.x + canvas.width / 2) / camera.zoom,
            cursorY: (camera.y + canvas.height / 2) / camera.zoom,
            gameTime: gameTime,
            dayCount: dayCount
        };
        
        const localResult = tryLocalGodCommand(command, context);

        if (localResult) {
            responseDiv.textContent = localResult.message || 'Komut islendi!';
            document.getElementById('aiInput').value = '';
        } else {
        // Call AI API
        const response = await fetch(AI_API, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ command, context })
        });
        
        const data = await response.json();
        
        if (data.success && data.result) {
            const result = data.result;
            
            // Show success message
            responseDiv.textContent = result.message || 'Komut işlendi!';
            
            // Process entities
            if (result.entities && result.entities.length > 0) {
                for (const entityDef of result.entities) {
                    await spawnEntityFromDefinition(entityDef, result.count || 1, result.position || 'random');
                }
                // Refresh inventory to show new entities
                loadInventoryEntities();
            }

            handleAIWorldAction(result, context);
            
            // Clear input on success
            document.getElementById('aiInput').value = '';
            
        } else {
            responseDiv.textContent = '❌ ' + (data.error || 'Bir hata oluştu');
        }
        }
        
    } catch (error) {
        console.error('AI Error:', error);
        responseDiv.textContent = '❌ Bağlantı hatası';
    }
    
    // Reset state
    icon.setAttribute('name', 'arrow-up');
    isProcessingCommand = false;
    
    // Hide response after delay
    setTimeout(() => {
        responseDiv.classList.remove('visible');
    }, 3000);
}

function handleAIWorldAction(result, context) {
    if (!result || !result.action) return false;

    const action = normalizeTextKey(result.action);
    if (action === 'spawn') return false;

    if (['modify', 'evolve', 'teach', 'bless', 'curse'].includes(action)) {
        const targets = resolveCommandTargets(result, context, action);
        targets.forEach(entity => applyCommandToEntity(entity, result, action));

        if (['modify', 'evolve', 'teach'].includes(action)) {
            const target = normalizeEntityTarget(result.target || result.entityId || result.species || result.id);
            const patch = buildPatchFromCommandResult(result, action);
            applySpeciesPatch(target, patch, { action, applyExisting: false });
        }

        return targets.length > 0;
    }

    if (action === 'terraform') {
        const center = resolveCommandPosition(result.position || 'cursor', context);
        const biome = normalizeBiomeName(result.biome || result.targetBiome || result.terrain || 'GRASS');
        terraformBiome(center.x, center.y, result.radius || 80, biome);
        return true;
    }

    if (['relation', 'rule', 'rule_create'].includes(action)) {
        const rule = buildWorldRuleFromResult(result);
        return !!addWorldRule(rule);
    }

    if (['disaster', 'effect'].includes(action)) {
        return handleDisasterAction(result, context);
    }

    return false;
}

function resolveCommandTargets(result, context, action) {
    const target = normalizeEntityTarget(result.target || result.entityId || result.species || result.id);
    const living = entities.filter(e => e.isCreature && !e.dead);

    if (!target || target === 'nearby' || target === 'selected') {
        const center = resolveCommandPosition(result.position || 'cursor', context);
        return living.filter(e => Math.hypot(e.x - center.x, e.y - center.y) < (result.radius || 140));
    }

    if (target === 'all' || target === 'everyone') {
        return living;
    }

    return living.filter(e => entityMatchesSpecies(e, target));
}

function normalizeEntityTarget(target) {
    if (!target) return target;
    const key = normalizeTextKey(target);
    const aliases = {
        maymun: 'monkey',
        maymunlar: 'monkey',
        maymunlari: 'monkey',
        maymunlara: 'monkey',
        insan: 'human',
        insanlar: 'human',
        insanlari: 'human',
        insanlara: 'human',
        kurt: 'wolf',
        kurtlar: 'wolf',
        aslan: 'lion',
        aslanlar: 'lion',
        kus: 'bird',
        kuslar: 'bird',
        balik: 'fish',
        baliklar: 'fish',
        inek: 'cow',
        inekler: 'cow',
        tavuk: 'chicken',
        tavuklar: 'chicken',
        koyun: 'sheep',
        koyunlar: 'sheep',
        ayi: 'bear',
        ayilar: 'bear',
        fil: 'elephant',
        filler: 'elephant',
        tavsan: 'rabbit',
        tavsanlar: 'rabbit',
        yilan: 'snake',
        yilanlar: 'snake',
        geyik: 'deer',
        geyikler: 'deer',
        ejderhalar: 'dragon',
        ejderha: 'dragon'
    };
    return aliases[key] || key;
}

function resolveCommandPosition(position, context) {
    if (typeof position === 'object' && position !== null) {
        return { x: position.x || context.cursorX, y: position.y || context.cursorY };
    }

    if (position === 'center') {
        return { x: MAP_W * PIXEL / 2, y: MAP_H * PIXEL / 2 };
    }

    if (position === 'random') {
        return { x: Math.random() * MAP_W * PIXEL, y: Math.random() * MAP_H * PIXEL };
    }

    return { x: context.cursorX, y: context.cursorY };
}

function applyCommandToEntity(entity, result, action) {
    if (!entity || entity.dead) return;

    const patch = buildPatchFromCommandResult(result, action);
    applyPatchToEntity(entity, patch, action);

    if (action === 'teach') {
        if (entity.stats.intelligence < 6) entity.stats.intelligence = 6;
        if (result.technology || result.tools || result.skill || result.knowledge) {
            applyTechnologyPatch(entity, buildPatchFromCommandResult(result, action).technology || {});
        }
    }

    if (action === 'bless') {
        entity.health = Math.min(entity.maxHealth, entity.health + 25);
        entity.needs.energy = Math.min(100, entity.needs.energy + 20);
        entity.statusEffects.blessed = { time: 8000 };
    }

    if (action === 'curse') {
        entity.takeDamage(result.effect?.damage || 10);
        entity.needs.energy = Math.max(0, entity.needs.energy - 20);
        entity.statusEffects.cursed = { time: 8000 };
    }
}

function normalizeBiomeName(name) {
    const key = normalizeTextKey(name).toUpperCase();
    const upper = String(name).toUpperCase().replace(/[^A-Z_]/g, '_');
    const aliases = {
        WATER: 'SHALLOW',
        SU: 'SHALLOW',
        GOL: 'SHALLOW',
        NEHIR: 'SHALLOW',
        SEA: 'OCEAN',
        DENIZ: 'OCEAN',
        OKYANUS: 'OCEAN',
        OCEAN: 'OCEAN',
        FOREST: 'FOREST',
        ORMAN: 'FOREST',
        JUNGLE: 'JUNGLE',
        GRASS: 'GRASS',
        CAYIR: 'GRASS',
        OTLAK: 'GRASS',
        DESERT: 'DESERT',
        COL: 'DESERT',
        MOUNTAIN: 'MOUNTAIN',
        DAG: 'MOUNTAIN',
        SNOW: 'SNOW',
        KAR: 'SNOW',
        BUZ: 'SNOW',
        BEACH: 'BEACH'
    };
    return C[upper] ? upper : (C[key] ? key : (aliases[upper] || aliases[key] || 'GRASS'));
}

function terraformBiome(centerX, centerY, radius, biome) {
    const tileRadius = Math.max(1, Math.floor(radius / PIXEL));
    const centerTileX = Math.floor(centerX / PIXEL);
    const centerTileY = Math.floor(centerY / PIXEL);

    for (let y = centerTileY - tileRadius; y <= centerTileY + tileRadius; y++) {
        if (y < 0 || y >= MAP_H) continue;
        for (let x = centerTileX - tileRadius; x <= centerTileX + tileRadius; x++) {
            if (x < 0 || x >= MAP_W) continue;
            const dist = Math.hypot(x - centerTileX, y - centerTileY);
            if (dist <= tileRadius) {
                worldMap[y][x] = biome;
            }
        }
    }

    terrainDirty = true;
}

function applyTerrainEffect(centerX, centerY, radius, effect) {
    if (!worldMap.length) return;

    const tileRadius = Math.max(1, Math.floor(radius / PIXEL));
    const centerTileX = Math.floor(centerX / PIXEL);
    const centerTileY = Math.floor(centerY / PIXEL);
    let changed = false;

    for (let y = centerTileY - tileRadius; y <= centerTileY + tileRadius; y++) {
        if (y < 0 || y >= MAP_H) continue;
        for (let x = centerTileX - tileRadius; x <= centerTileX + tileRadius; x++) {
            if (x < 0 || x >= MAP_W) continue;
            if (Math.hypot(x - centerTileX, y - centerTileY) > tileRadius) continue;

            const biome = worldMap[y][x];
            if (effect === 'burn') {
                if (['FOREST', 'FOREST_DARK', 'JUNGLE'].includes(biome)) {
                    worldMap[y][x] = 'GRASS_LIGHT';
                    changed = true;
                } else if (['GRASS', 'GRASS_LIGHT', 'SAVANNA'].includes(biome)) {
                    worldMap[y][x] = 'DESERT';
                    changed = true;
                }
            }

            if (effect === 'freeze' && ['SHALLOW', 'OCEAN', 'DEEP_OCEAN'].includes(biome)) {
                worldMap[y][x] = 'SNOW';
                changed = true;
            }
        }
    }

    if (changed) terrainDirty = true;
}

function flushTerrainChanges() {
    if (!terrainDirty) return;
    generateDecorations();
    createWorldCanvas();
    terrainDirty = false;
}

// Spawn entity into the world
async function spawnEntityFromDefinition(entityDef, count = 1, position = 'random') {
    const registered = speciesRegistry[normalizeEntityTarget(entityDef.id)]?.definition;
    if (registered) {
        entityDef = mergeBlueprint(entityDef, registered);
    }
    registerSpeciesBlueprint(entityDef);

    // Check if entity exists in cache
    const entityId = entityDef.id;
    
    if (!entityCache[entityId]) {
        // Check if exists on server
        const existsResponse = await fetch(`${ENTITY_API}?action=exists&id=${entityId}`);
        const existsData = await existsResponse.json();
        
        if (!existsData.exists) {
            // Save new entity to server
            await fetch(`${ENTITY_API}?action=save`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(entityDef)
            });
            console.log('New entity saved:', entityId);
        }
        
        // Cache the entity
        entityCache[entityId] = entityDef;
    }
    
    // Increment usage count
    fetch(`${ENTITY_API}?action=increment&id=${entityId}`);
    
    // Create entity instances
    for (let i = 0; i < count; i++) {
        let x, y;
        
        if (position === 'random') {
            const stats = entityDef.stats || {};
            const habitat = uniqueArray(entityDef.habitat, stats.habitat);
            const waterOnly = (stats.aquatic || habitat.includes('water')) && !stats.amphibious && !habitat.includes('land') && !habitat.includes('air');
            const canFly = stats.flying || habitat.includes('air') || asArray(entityDef.abilities).includes('flight');

            // Random valid position for the entity habitat
            let attempts = 0;
            do {
                x = Math.random() * MAP_W * PIXEL;
                y = Math.random() * MAP_H * PIXEL;
                const mapX = Math.floor(x / PIXEL);
                const mapY = Math.floor(y / PIXEL);
                const biome = worldMap[mapY]?.[mapX];
                const isWaterBiome = ['DEEP_OCEAN', 'OCEAN', 'SHALLOW'].includes(biome);
                if (biome && (canFly || (waterOnly ? isWaterBiome : !isWaterBiome))) break;
                attempts++;
            } while (attempts < 50);
        } else if (position === 'center') {
            x = MAP_W * PIXEL / 2 + (Math.random() - 0.5) * 50;
            y = MAP_H * PIXEL / 2 + (Math.random() - 0.5) * 50;
        } else if (position === 'cursor') {
            x = (camera.x + canvas.width / 2) / camera.zoom + (Math.random() - 0.5) * 50;
            y = (camera.y + canvas.height / 2) / camera.zoom + (Math.random() - 0.5) * 50;
        } else if (typeof position === 'object') {
            x = position.x + (Math.random() - 0.5) * 30;
            y = position.y + (Math.random() - 0.5) * 30;
        }
        
        const entity = new Entity(entityDef, x, y);
        let corrected = false;
        if (!entity.canOccupy(entity.x, entity.y)) {
            const safe = entity.findNearestValidPosition(650);
            if (safe) {
                entity.x = safe.x;
                entity.y = safe.y;
                entity.lastSafePosition = safe;
                corrected = true;
            }
        }
        entities.push(entity);
        if (corrected) {
            console.log(`Adjusted ${entityId} spawn to a valid ${getBiomeAt(entity.x, entity.y)} biome`);
        }
    }
    
    console.log(`Spawned ${count}x ${entityId}`);
}

// Update all entities
function updateEntities(dt) {
    entities = entities.filter(e => e.update(dt));
}

// Render all entities
function renderEntities() {
    entities.forEach(e => e.render(ctx, camera.x, camera.y, camera.zoom));
}

// =====================================================
// INVENTORY/PALETTE SYSTEM
// =====================================================
let inventoryEntities = [];
let selectedEntity = null;
let placementMode = false;
let currentFilter = 'all';

// Load all entities from server
async function loadInventoryEntities() {
    try {
        const response = await fetch(`${ENTITY_API}?action=list`);
        const data = await response.json();
        
        if (data.success && data.entities) {
            inventoryEntities = [];
            
            // Load full metadata for each entity
            for (const [id, info] of Object.entries(data.entities)) {
                const metaResponse = await fetch(`${ENTITY_API}?action=get&id=${id}`);
                const metaData = await metaResponse.json();
                
                if (metaData.success && metaData.entity) {
                    inventoryEntities.push(metaData.entity);
                }
            }
            
            renderInventory();
        }
    } catch (error) {
        console.error('Error loading inventory:', error);
    }
}

// Render inventory grid
function renderInventory() {
    const grid = document.getElementById('inventoryGrid');
    const countEl = document.getElementById('entityCount');
    
    // Filter entities
    const filtered = currentFilter === 'all' 
        ? inventoryEntities 
        : inventoryEntities.filter(e => e.category === currentFilter);
    
    countEl.textContent = `${filtered.length} varlık`;
    
    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="inventory-empty">
                <ion-icon name="help-circle-outline"></ion-icon>
                <p>${currentFilter === 'all' ? 'Henüz varlık yok' : 'Bu kategoride varlık yok'}</p>
                <small>AI komutları ile varlık oluşturun</small>
            </div>
        `;
        return;
    }
    
    grid.innerHTML = filtered.map(entity => {
        return `
            <div class="entity-card ${selectedEntity?.id === entity.id ? 'selected' : ''}" 
                 data-entity-id="${entity.id}">
                <canvas class="entity-icon-canvas" data-entity-id="${entity.id}"
                        width="48" height="48"></canvas>
                <div class="name">${entity.name || entity.id}</div>
                <div class="category">${entity.category}</div>
            </div>
        `;
    }).join('');
    
    // Draw entity icons using sprite system
    grid.querySelectorAll('.entity-icon-canvas').forEach(iconCanvas => {
        const ctx = iconCanvas.getContext('2d');
        const entityId = iconCanvas.dataset.entityId;
        const entity = inventoryEntities.find(e => e.id === entityId);
        const size = 48;
        
        ctx.clearRect(0, 0, size, size);
        
        // Check if we have a hardcoded sprite
        if (typeof SPRITES !== 'undefined' && SPRITES[entityId]) {
            const spriteData = SPRITES[entityId];
            const frame = spriteData.frames.idle[0];
            const { w, h } = spriteData.size;
            
            // Calculate pixel size to fit in icon
            const pixelSize = Math.floor(Math.min(size / w, size / h) * 0.9);
            const offsetX = (size - w * pixelSize) / 2;
            const offsetY = (size - h * pixelSize) / 2;
            
            // Draw each pixel
            for (let y = 0; y < frame.length; y++) {
                const row = frame[y];
                for (let x = 0; x < row.length; x++) {
                    const char = row[x];
                    if (char === '_' || char === ' ') continue;
                    
                    const color = COLORS[char];
                    if (!color) continue;
                    
                    ctx.fillStyle = color;
                    ctx.fillRect(
                        offsetX + x * pixelSize,
                        offsetY + y * pixelSize,
                        pixelSize,
                        pixelSize
                    );
                }
            }
        } else {
            // Fallback to simple shape for non-sprite entities
            const color = entity?.visuals?.primaryColor || '#888';
            const shape = entity?.visuals?.shape || 'circle';
            const center = size / 2;
            
            ctx.fillStyle = color;
            
            switch (shape) {
                case 'humanoid':
                    ctx.beginPath();
                    ctx.arc(center, 12, 8, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.fillRect(center - 6, 20, 12, 16);
                    ctx.fillRect(center - 6, 36, 5, 10);
                    ctx.fillRect(center + 1, 36, 5, 10);
                    break;
                case 'quadruped':
                    ctx.fillRect(8, 18, 32, 14);
                    ctx.beginPath();
                    ctx.arc(38, 18, 8, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.fillRect(10, 32, 5, 10);
                    ctx.fillRect(18, 32, 5, 10);
                    ctx.fillRect(28, 32, 5, 10);
                    ctx.fillRect(36, 32, 5, 10);
                    break;
                default:
                    ctx.beginPath();
                    ctx.arc(center, center, 16, 0, Math.PI * 2);
                    ctx.fill();
            }
        }
    });
    
    // Add click handlers
    grid.querySelectorAll('.entity-card').forEach(card => {
        card.addEventListener('click', () => {
            const entityId = card.dataset.entityId;
            selectEntityForPlacement(entityId);
        });
    });
}

// Select entity for placement
function selectEntityForPlacement(entityId) {
    const entity = inventoryEntities.find(e => e.id === entityId);
    if (!entity) return;
    
    selectedEntity = entity;
    placementMode = true;
    
    // Update UI
    renderInventory();
    document.getElementById('placementIndicator').classList.add('visible');
    document.getElementById('placementName').textContent = entity.name || entity.id;
    canvas.classList.add('placing');
    
    // Close inventory on mobile
    if (window.innerWidth < 768) {
        toggleInventory(false);
    }
}

// Cancel placement
function cancelPlacement() {
    selectedEntity = null;
    placementMode = false;
    
    document.getElementById('placementIndicator').classList.remove('visible');
    canvas.classList.remove('placing');
    renderInventory();
}

// Place entity at position
async function placeEntityAt(screenX, screenY) {
    if (!selectedEntity || !placementMode) return;
    
    // Convert screen coordinates to world coordinates
    const worldX = (screenX + camera.x) / camera.zoom;
    const worldY = (screenY + camera.y) / camera.zoom;
    
    const registered = speciesRegistry[normalizeEntityTarget(selectedEntity.id)]?.definition;
    const definition = registered ? mergeBlueprint(selectedEntity, registered) : selectedEntity;
    registerSpeciesBlueprint(definition);

    // Create entity at position
    const entity = new Entity(definition, worldX, worldY);
    let corrected = false;
    if (!entity.canOccupy(entity.x, entity.y)) {
        const safe = entity.findNearestValidPosition(650);
        if (safe) {
            entity.x = safe.x;
            entity.y = safe.y;
            entity.lastSafePosition = safe;
            corrected = true;
        }
    }
    entities.push(entity);
    
    // Increment usage count
    fetch(`${ENTITY_API}?action=increment&id=${definition.id}`);
    
    // Show feedback
    const responseDiv = document.getElementById('aiResponse');
    responseDiv.textContent = `✓ ${selectedEntity.name} yerleştirildi!`;
    responseDiv.classList.add('visible');
    setTimeout(() => responseDiv.classList.remove('visible'), 2000);
    
    console.log(`Placed ${definition.id} at (${worldX.toFixed(0)}, ${worldY.toFixed(0)})`);
}

// Toggle inventory panel
function toggleInventory(show = null) {
    const inventory = document.getElementById('entityInventory');
    const shouldShow = show !== null ? show : !inventory.classList.contains('visible');
    
    if (shouldShow) {
        inventory.classList.add('visible');
        loadInventoryEntities(); // Refresh entities
    } else {
        inventory.classList.remove('visible');
    }
}

// Setup inventory event listeners
function setupInventory() {
    // Toggle button
    document.getElementById('inventoryToggle').addEventListener('click', () => toggleInventory());
    
    // Close button
    document.getElementById('inventoryClose').addEventListener('click', () => toggleInventory(false));
    
    // Filter buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentFilter = btn.dataset.filter;
            renderInventory();
        });
    });
    
    // ESC to cancel placement
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && placementMode) {
            cancelPlacement();
        }
    });
    
    // Canvas click for placement
    canvas.addEventListener('click', (e) => {
        if (placementMode && selectedEntity) {
            placeEntityAt(e.clientX, e.clientY);
        }
    });
}

// =====================================================
// AI BRAIN PANEL - Shows learned interaction rules
// =====================================================

// Toggle brain panel
function toggleBrainPanel(show = null) {
    const panel = document.getElementById('aiBrainPanel');
    const shouldShow = show !== null ? show : !panel.classList.contains('visible');
    
    if (shouldShow) {
        panel.classList.add('visible');
        refreshBrainPanel();
    } else {
        panel.classList.remove('visible');
    }
}

// Refresh brain panel with latest rules
async function refreshBrainPanel() {
    try {
        const response = await fetch(`${INTERACTION_API}?action=get_rules`);
        const data = await response.json();
        
        if (data.success && data.rules) {
            renderBrainRules(data.rules);
        }
    } catch (error) {
        console.error('Failed to load brain rules:', error);
    }
}

// Render brain rules
function renderBrainRules(rulesData) {
    const rulesContainer = document.getElementById('brainRules');
    const rules = rulesData.rules || {};
    const ruleCount = Object.keys(rules).length;
    
    // Update stats
    document.getElementById('ruleCount').textContent = ruleCount;
    
    // Calculate total cache hits
    let totalHits = 0;
    Object.values(rules).forEach(rule => {
        totalHits += rule.cacheHits || 0;
    });
    document.getElementById('cacheHits').textContent = totalHits;
    
    if (ruleCount === 0) {
        rulesContainer.innerHTML = `
            <div class="brain-empty">
                <ion-icon name="sparkles-outline"></ion-icon>
                <p>Henüz öğrenilen kural yok</p>
                <small>Varlıklar etkileşime girdikçe AI öğrenecek</small>
            </div>
        `;
        return;
    }
    
    // Render rules
    rulesContainer.innerHTML = Object.entries(rules)
        .sort((a, b) => (b[1].cacheHits || 0) - (a[1].cacheHits || 0))
        .map(([key, rule]) => {
            const action = rule.result?.action || 'bilinmiyor';
            const description = rule.result?.description || `${rule.entity} → ${action}`;
            const hits = rule.cacheHits || 0;
            
            return `
                <div class="rule-item">
                    <div class="rule-key">${key.substring(0, 40)}${key.length > 40 ? '...' : ''}</div>
                    <div class="rule-action">${description}</div>
                    <div class="rule-meta">
                        <span>🎯 ${action}</span>
                        <span>📊 ${hits} kullanım</span>
                    </div>
                </div>
            `;
        }).join('');
}

// Clear all brain rules
async function clearBrainRules() {
    if (!confirm('Tüm öğrenilen kuralları silmek istediğinizden emin misiniz?')) {
        return;
    }
    
    try {
        const response = await fetch(`${INTERACTION_API}?action=clear_rules`);
        const data = await response.json();
        
        if (data.success) {
            // Clear local cache too
            interactionCache = {};
            refreshBrainPanel();
            console.log('🧠 All brain rules cleared');
        }
    } catch (error) {
        console.error('Failed to clear brain rules:', error);
    }
}

// Setup brain panel event listeners
function setupBrainPanel() {
    // Toggle button
    document.getElementById('brainToggle').addEventListener('click', () => toggleBrainPanel());
    
    // Close button
    document.getElementById('brainClose').addEventListener('click', () => toggleBrainPanel(false));
}

// =====================================================
// WORLD STATS PANEL
// =====================================================
let totalDeathCount = 0;

function toggleStatsPanel(show = null) {
    const panel = document.getElementById('worldStatsPanel');
    const shouldShow = show !== null ? show : !panel.classList.contains('visible');
    
    if (shouldShow) {
        panel.classList.add('visible');
        updateStatsPanel();
    } else {
        panel.classList.remove('visible');
    }
}

function updateStatsPanel() {
    // Total population
    const livingCreatures = entities.filter(e => e.isCreature && !e.dead);
    document.getElementById('totalPopulation').textContent = livingCreatures.length;
    document.getElementById('totalTribes').textContent = tribes.length;
    document.getElementById('totalSettlements').textContent = settlements.length;
    document.getElementById('totalDeaths').textContent = totalDeathCount;
    
    // Species breakdown
    const speciesCounts = {};
    livingCreatures.forEach(e => {
        speciesCounts[e.id] = (speciesCounts[e.id] || 0) + 1;
    });
    
    const speciesListEl = document.getElementById('speciesList');
    if (Object.keys(speciesCounts).length === 0) {
        speciesListEl.innerHTML = '<div style="color:#555;font-size:0.7rem;text-align:center;padding:10px;">Henüz canlı yok</div>';
    } else {
        speciesListEl.innerHTML = Object.entries(speciesCounts)
            .sort((a, b) => b[1] - a[1])
            .map(([species, count]) => `
                <div class="species-item">
                    <span class="name">${species.charAt(0).toUpperCase() + species.slice(1)}</span>
                    <span class="count">${count}</span>
                </div>
            `).join('');
    }
    
    // Tribes list
    const tribeListEl = document.getElementById('tribeListCompact');
    if (tribes.length === 0) {
        tribeListEl.innerHTML = '<div style="color:#555;font-size:0.7rem;text-align:center;padding:10px;">Henüz kabile yok</div>';
    } else {
        tribeListEl.innerHTML = tribes.map(tribe => {
            const memberCount = tribe.members?.filter(uid => 
                entities.some(e => e.uid === uid && !e.dead)
            ).length || 0;
            const isAtWar = tribe.atWar?.length > 0;
            
            return `
                <div class="tribe-compact">
                    <div class="color-dot" style="background:${tribe.color}"></div>
                    <div class="info">
                        <div class="name">${tribe.name}</div>
                        <div class="members">${memberCount} üye • Seviye ${tribe.developmentLevel || 1}</div>
                    </div>
                    <span class="status ${isAtWar ? 'war' : 'peace'}">${isAtWar ? 'Savaşta' : 'Barış'}</span>
                </div>
            `;
        }).join('');
    }
}

function setupStatsPanel() {
    document.getElementById('statsToggle').addEventListener('click', () => toggleStatsPanel());
    document.getElementById('statsClose').addEventListener('click', () => toggleStatsPanel(false));
    
    // Update stats every 2 seconds
    setInterval(() => {
        if (document.getElementById('worldStatsPanel').classList.contains('visible')) {
            updateStatsPanel();
        }
    }, 2000);
}

// =====================================================
// ENTITY DETAIL PANEL - Click to select entities
// =====================================================
let selectedEntityForDetail = null;

function showEntityDetail(entity) {
    if (!entity || entity.dead) return;
    
    selectedEntityForDetail = entity;
    const panel = document.getElementById('entityDetailPanel');
    
    // Set header
    document.getElementById('detailEntityName').textContent = entity.definition?.name || entity.id;
    
    const genderEl = document.getElementById('detailEntityGender');
    if (entity.gender) {
        genderEl.textContent = entity.gender === 'male' ? '♂️' : '♀️';
        genderEl.style.display = 'inline';
    } else {
        genderEl.style.display = 'none';
    }
    
    // Build body content
    let html = '';
    
    // Basic info
    html += `
        <div class="detail-section">
            <div class="detail-section-title"><ion-icon name="information-circle-outline"></ion-icon> Temel Bilgiler</div>
            <div class="detail-stat"><span class="label">Tür</span><span class="value">${entity.id}</span></div>
            <div class="detail-stat"><span class="label">Yaş</span><span class="value">${entity.age?.toFixed(1) || 0} gün</span></div>
            <div class="detail-stat"><span class="label">Durum</span><span class="value">${getStateText(entity.state)}</span></div>
            ${entity.health !== undefined ? `<div class="detail-stat"><span class="label">Sağlık</span><span class="value">${Math.round(entity.health)}/${entity.maxHealth}</span></div>` : ''}
        </div>
    `;
    
    // Needs (if creature)
    if (entity.isCreature && entity.needs) {
        html += `
            <div class="detail-section">
                <div class="detail-section-title"><ion-icon name="heart-outline"></ion-icon> İhtiyaçlar</div>
                ${renderNeedBar('Açlık', entity.needs.hunger, 'hunger')}
                ${renderNeedBar('Susuzluk', entity.needs.thirst, 'thirst')}
                ${renderNeedBar('Enerji', entity.needs.energy, 'energy')}
                ${renderNeedBar('Sosyal', entity.needs.social, 'social')}
                ${renderNeedBar('Üreme', entity.needs.reproduction, 'reproduction')}
            </div>
        `;
    }
    
    // Stats
    if (entity.stats) {
        html += `
            <div class="detail-section">
                <div class="detail-section-title"><ion-icon name="fitness-outline"></ion-icon> Özellikler</div>
                <div class="detail-stat"><span class="label">Zeka</span><span class="value">${entity.stats.intelligence || '?'}</span></div>
                <div class="detail-stat"><span class="label">Güç</span><span class="value">${entity.stats.strength || '?'}</span></div>
                <div class="detail-stat"><span class="label">Hız</span><span class="value">${entity.stats.speed || '?'}</span></div>
                <div class="detail-stat"><span class="label">Ömür</span><span class="value">${entity.stats.lifespan || '?'} gün</span></div>
            </div>
        `;
    }
    
    // Technology & Tools
    if (entity.technology && entity.technology.tools?.length > 0) {
        html += `
            <div class="detail-section">
                <div class="detail-section-title"><ion-icon name="construct-outline"></ion-icon> Teknoloji (Seviye ${entity.technology.level})</div>
                <div class="tool-list">
                    ${entity.technology.tools.map(tool => `<span class="tool-tag">${tool.replace('_', ' ')}</span>`).join('')}
                </div>
            </div>
        `;
    }
    
    // Tribe
    if (entity.tribe) {
        const tribe = getTribe(entity.tribe);
        if (tribe) {
            html += `
                <div class="detail-section">
                    <div class="detail-section-title"><ion-icon name="flag-outline"></ion-icon> Kabile</div>
                    <div class="detail-stat"><span class="label">İsim</span><span class="value" style="color:${tribe.color}">${tribe.name}</span></div>
                    <div class="detail-stat"><span class="label">Rol</span><span class="value">${tribe.leader === entity.uid ? '👑 Lider' : 'Üye'}</span></div>
                </div>
            `;
        }
    }
    
    // Family
    const parents = entity.parents?.map(uid => entities.find(e => e.uid === uid)).filter(e => e);
    const children = entity.children?.map(uid => entities.find(e => e.uid === uid)).filter(e => e);
    
    if ((parents?.length > 0) || (children?.length > 0)) {
        html += `<div class="detail-section"><div class="detail-section-title"><ion-icon name="people-outline"></ion-icon> Aile</div>`;
        
        parents?.forEach(p => {
            if (p) {
                html += `
                    <div class="family-member" onclick="showEntityDetail(entities.find(e => e.uid === '${p.uid}'))">
                        <span class="icon">${p.gender === 'male' ? '👨' : '👩'}</span>
                        <div class="info">
                            <div class="name">${p.definition?.name || p.id}</div>
                            <div class="relation">Ebeveyn ${p.dead ? '(Ölü)' : ''}</div>
                        </div>
                    </div>
                `;
            }
        });
        
        children?.forEach(c => {
            if (c) {
                html += `
                    <div class="family-member" onclick="showEntityDetail(entities.find(e => e.uid === '${c.uid}'))">
                        <span class="icon">${c.gender === 'male' ? '👦' : '👧'}</span>
                        <div class="info">
                            <div class="name">${c.definition?.name || c.id}</div>
                            <div class="relation">Çocuk ${c.dead ? '(Ölü)' : ''}</div>
                        </div>
                    </div>
                `;
            }
        });
        
        html += `</div>`;
    }
    
    
    // AI PROMPT SECTION
    html += `
        <div class="entity-prompt-section">
            <div class="detail-section-title"><ion-icon name="sparkles-outline"></ion-icon> Varlık Düzenle (AI)</div>
            <div class="prompt-input-group">
                <input type="text" id="entityPromptInput" placeholder="Örn: İnsan zekası ekle..." onkeydown="if(event.key==='Enter') applyEntityPrompt('${entity.uid}')">
                <button onclick="applyEntityPrompt('${entity.uid}')"><ion-icon name="arrow-forward"></ion-icon></button>
            </div>
        </div>
    `;

    document.getElementById('entityDetailBody').innerHTML = html;
    panel.classList.add('visible');
}

function renderNeedBar(label, value, type) {
    const val = Math.round(value || 0);
    return `
        <div class="need-bar">
            <span class="label">${label}</span>
            <div class="bar"><div class="fill ${type}" style="width:${val}%"></div></div>
            <span class="value">${val}%</span>
        </div>
    `;
}

function getStateText(state) {
    const stateMap = {
        'idle': '😌 Boşta',
        'walk': '🚶 Yürüyor',
        'fly': '🪽 Uçuyor',
        'swim': '🌊 Yüzüyor',
        'swimming': '⚠️ Sudan çıkmaya çalışıyor',
        'stranded': '⚠️ Habitat dışında',
        'eating': '🍽️ Yiyor',
        'drinking': '💧 İçiyor',
        'resting': '😴 Dinleniyor',
        'hunting': '🎯 Avlanıyor',
        'fleeing': '😰 Kaçıyor',
        'attacking': '⚔️ Saldırıyor',
        'socializing': '💬 Sosyalleşiyor',
        'gathering': '⛏️ Topluyor',
        'dead': '💀 Ölü'
    };
    return stateMap[state] || state || 'Bilinmiyor';
}

function hideEntityDetail() {
    selectedEntityForDetail = null;
    document.getElementById('entityDetailPanel').classList.remove('visible');
}

function setupEntityDetailPanel() {
    document.getElementById('entityDetailClose').addEventListener('click', hideEntityDetail);
    
    // Update detail panel if visible
    setInterval(() => {
        if (selectedEntityForDetail && document.getElementById('entityDetailPanel').classList.contains('visible')) {
            if (selectedEntityForDetail.dead) {
                hideEntityDetail();
            } else {
                showEntityDetail(selectedEntityForDetail);
            }
        }
    }, 500);
}

// Click on canvas to select entity
function handleEntityClick(screenX, screenY) {
    if (placementMode) return; // Don't select when placing
    
    const worldX = (screenX + camera.x) / camera.zoom;
    const worldY = (screenY + camera.y) / camera.zoom;
    
    // Find closest entity within 30 pixels
    let closestEntity = null;
    let closestDist = 30;
    
    for (const entity of entities) {
        if (entity.dead) continue;
        
        const dx = entity.x - worldX;
        const dy = entity.y - worldY;
        const dist = Math.hypot(dx, dy);
        
        if (dist < closestDist) {
            closestDist = dist;
            closestEntity = entity;
        }
    }
    
    if (closestEntity) {
        showEntityDetail(closestEntity);
    }
}

// =====================================================
// NATURAL DISASTER SYSTEM - With Mouse Targeting
// =====================================================
let activeDisasters = [];
let disasterTargetingMode = null; // null or disaster type string

// Enter targeting mode for disasters
function enterDisasterMode(type) {
    // If already in this mode, cancel it
    if (disasterTargetingMode === type) {
        cancelDisasterMode();
        return;
    }
    
    // Clear other active buttons
    document.querySelectorAll('.disaster-btn').forEach(btn => btn.classList.remove('active'));
    
    // Set targeting mode
    disasterTargetingMode = type;
    
    // Highlight active button
    const btnId = 'disaster' + type.charAt(0).toUpperCase() + type.slice(1);
    const activeBtn = document.getElementById(btnId);
    if (activeBtn) activeBtn.classList.add('active');
    
    // Add targeting class to canvas
    canvas.classList.add('disaster-targeting');
    
    // Show indicator
    const indicator = document.getElementById('disasterIndicator');
    const typeNames = {
        'meteor': '☄️ Meteor',
        'earthquake': '🌋 Deprem',
        'tornado': '🌀 Kasırga',
        'flood': '🌊 Sel',
        'lightning': '⚡ Yıldırım'
    };
    document.getElementById('disasterTypeName').textContent = typeNames[type] || type;
    indicator.style.display = 'flex';
    
    console.log(`🎯 Disaster targeting mode: ${type} - Click on map to place`);
}

function cancelDisasterMode() {
    disasterTargetingMode = null;
    document.querySelectorAll('.disaster-btn').forEach(btn => btn.classList.remove('active'));
    canvas.classList.remove('disaster-targeting');
    document.getElementById('disasterIndicator').style.display = 'none';
}

// Handle disaster placement on click
function handleDisasterClick(screenX, screenY) {
    if (!disasterTargetingMode) return false;
    
    const worldX = (screenX + camera.x) / camera.zoom;
    const worldY = (screenY + camera.y) / camera.zoom;
    
    triggerDisasterAt(disasterTargetingMode, worldX, worldY);
    cancelDisasterMode();
    return true;
}

// Trigger disaster at specific world coordinates
function triggerDisasterAt(type, x, y) {
    switch(type) {
        case 'meteor':
            triggerMeteor(x, y);
            break;
        case 'earthquake':
            triggerEarthquakeAt(x, y);
            break;
        case 'tornado':
            triggerTornado(x, y);
            break;
        case 'flood':
            triggerFloodAt(x, y);
            break;
        case 'lightning':
            triggerLightningStorm(x, y);
            break;
    }
}

// Legacy function for backwards compatibility
function triggerDisaster(type) {
    const centerX = (camera.x + canvas.width / 2) / camera.zoom;
    const centerY = (camera.y + canvas.height / 2) / camera.zoom;
    triggerDisasterAt(type, centerX, centerY);
}

function triggerMeteor(x, y) {
    showDisasterAlert('meteor', '☄️ Meteor Düşüyor!');
    
    const meteorDef = {
        id: 'meteor',
        name: 'Meteor',
        category: 'event',
        behavior: { type: 'projectile', speed: 3, lifetime: 5000 },
        visuals: { primaryColor: '#ff5500', size: 'huge', glow: true, glowColor: '#ff8800', particles: ['fire', 'smoke'] }
    };
    
    const meteor = new Entity(meteorDef, x + (Math.random() - 0.5) * 100, -50);
    meteor.targetX = x;
    meteor.targetY = y;
    entities.push(meteor);
    
    // Screen shake
    camera.shakeAmount = 20;
    
    // Damage entities near impact after 2 seconds
    setTimeout(() => {
        const impactX = x;
        const impactY = y;
        
        entities.forEach(e => {
            if (e.isCreature && !e.dead) {
                const dist = Math.hypot(e.x - impactX, e.y - impactY);
                if (dist < 80) {
                    const damage = Math.max(10, 50 - dist);
                    e.takeDamage(damage);
                    console.log(`☄️ Meteor damaged ${e.id} for ${damage}`);
                }
            }
        });
        
        // Create crater effect
        const craterDef = {
            id: 'crater',
            name: 'Crater',
            category: 'effect',
            behavior: { type: 'stationary', lifetime: 30000 },
            visuals: { primaryColor: '#333333', size: 'huge' }
        };
        const crater = new Entity(craterDef, impactX, impactY);
        entities.push(crater);
        
        camera.shakeAmount = 30;
    }, 2000);
}

function triggerEarthquake() {
    // Legacy - use center of screen
    const centerX = (camera.x + canvas.width / 2) / camera.zoom;
    const centerY = (camera.y + canvas.height / 2) / camera.zoom;
    triggerEarthquakeAt(centerX, centerY);
}

function triggerEarthquakeAt(epicenterX, epicenterY) {
    showDisasterAlert('earthquake', '🌋 Deprem!');
    
    // Intense screen shake for 3 seconds
    camera.shakeAmount = 25;
    
    const affectRadius = 250; // Radius of earthquake effect
    
    let shakeCount = 0;
    const shakeInterval = setInterval(() => {
        camera.shakeAmount = 15 + Math.random() * 20;
        shakeCount++;
        
        // Damage to entities within radius
        entities.forEach(e => {
            const dist = Math.hypot(e.x - epicenterX, e.y - epicenterY);
            if (dist > affectRadius) return;
            
            const damageChance = 0.02 * (1 - dist / affectRadius);
            
            if (e.isCreature && !e.dead && Math.random() < damageChance) {
                e.takeDamage(5 + Math.random() * 10);
            }
            
            // Damage buildings near epicenter
            if (e.definition?.category === 'structure' && Math.random() < damageChance * 5) {
                e.opacity -= 0.1;
                if (e.opacity <= 0) {
                    e.dead = true;
                    console.log(`🏚️ ${e.id} destroyed by earthquake!`);
                }
            }
        });
        
        if (shakeCount > 30) { // 3 seconds
            clearInterval(shakeInterval);
            camera.shakeAmount = 0;
        }
    }, 100);
}

function triggerTornado(startX, startY) {
    showDisasterAlert('tornado', '🌀 Kasırga!');
    
    const tornadoDef = {
        id: 'tornado',
        name: 'Kasırga',
        category: 'event',
        behavior: { type: 'wander', speed: 3, lifetime: 15000 },
        visuals: { primaryColor: '#607d8b', size: 'huge' }
    };
    
    const tornado = new Entity(tornadoDef, startX, startY);
    tornado.isDisaster = true;
    entities.push(tornado);
    
    // Tornado movement and damage
    const tornadoInterval = setInterval(() => {
        if (tornado.dead || tornado.opacity <= 0) {
            clearInterval(tornadoInterval);
            return;
        }
        
        // Damage and throw nearby entities
        entities.forEach(e => {
            if (e === tornado || e.dead) return;
            
            const dist = Math.hypot(e.x - tornado.x, e.y - tornado.y);
            
            if (dist < 50) {
                if (e.isCreature) {
                    e.takeDamage(5);
                    // Throw entity away
                    const angle = Math.atan2(e.y - tornado.y, e.x - tornado.x);
                    e.x += Math.cos(angle) * 10;
                    e.y += Math.sin(angle) * 10;
                } else if (e.definition?.category === 'structure') {
                    e.opacity -= 0.05;
                    if (e.opacity <= 0) e.dead = true;
                }
            }
        });
        
        // Random movement
        tornado.x += (Math.random() - 0.5) * 20;
        tornado.y += (Math.random() - 0.5) * 20;
        
        // Clamp to map bounds
        tornado.x = Math.max(0, Math.min(MAP_W * PIXEL, tornado.x));
        tornado.y = Math.max(0, Math.min(MAP_H * PIXEL, tornado.y));
        
        camera.shakeAmount = 5;
    }, 200);
}

function triggerFlood() {
    // Legacy - use center of screen
    const centerX = (camera.x + canvas.width / 2) / camera.zoom;
    const centerY = (camera.y + canvas.height / 2) / camera.zoom;
    triggerFloodAt(centerX, centerY);
}

function triggerFloodAt(centerX, centerY) {
    showDisasterAlert('flood', '🌊 Sel!');
    
    const floodRadius = 200;
    
    // Find creatures in area and damage them
    let floodWaveCount = 0;
    const floodInterval = setInterval(() => {
        floodWaveCount++;
        
        entities.forEach(e => {
            if (!e.isCreature || e.dead) return;
            
            // Check if within flood area
            const distToCenter = Math.hypot(e.x - centerX, e.y - centerY);
            if (distToCenter > floodRadius) return;
            
            // Check if near water
            const nearWater = isWater(e.x + 20, e.y) || isWater(e.x - 20, e.y) ||
                              isWater(e.x, e.y + 20) || isWater(e.x, e.y - 20);
            
            if (nearWater) {
                // Push away from water and damage
                e.takeDamage(3);
                
                // Find direction away from water
                let pushX = 0, pushY = 0;
                if (isWater(e.x + 20, e.y)) pushX -= 5;
                if (isWater(e.x - 20, e.y)) pushX += 5;
                if (isWater(e.x, e.y + 20)) pushY -= 5;
                if (isWater(e.x, e.y - 20)) pushY += 5;
                
                e.x += pushX;
                e.y += pushY;
            }
            
            // Low elevation creatures (beach biome) also affected
            const biome = getBiomeAt(e.x, e.y);
            if (biome === 'BEACH' && Math.random() < 0.3) {
                e.takeDamage(2);
                e.y -= 3; // Push inland
            }
        });
        
        if (floodWaveCount > 50) { // 10 seconds
            clearInterval(floodInterval);
        }
    }, 200);
}

function triggerLightningStorm(centerX, centerY) {
    showDisasterAlert('lightning', '⚡ Yıldırım Fırtınası!');
    
    let strikeCount = 0;
    const stormInterval = setInterval(() => {
        strikeCount++;
        
        // Random lightning strikes
        const strikeX = centerX + (Math.random() - 0.5) * 300;
        const strikeY = centerY + (Math.random() - 0.5) * 300;
        
        // Create lightning effect
        const lightningDef = {
            id: 'lightning',
            name: 'Yıldırım',
            category: 'effect',
            behavior: { type: 'stationary', lifetime: 500 },
            visuals: { primaryColor: '#ffff00', size: 'large', glow: true, glowColor: '#ffffff' }
        };
        const lightning = new Entity(lightningDef, strikeX, strikeY);
        entities.push(lightning);
        
        // Flash and shake
        camera.shakeAmount = 10;
        
        // Damage entities at strike location
        entities.forEach(e => {
            if (e.isCreature && !e.dead) {
                const dist = Math.hypot(e.x - strikeX, e.y - strikeY);
                if (dist < 30) {
                    e.takeDamage(30 + Math.random() * 20);
                    console.log(`⚡ Lightning struck ${e.id}!`);
                }
            }
        });
        
        // Spawn fire at strike location (small chance)
        if (Math.random() < 0.3) {
            const fireDef = {
                id: 'fire',
                name: 'Ateş',
                category: 'effect',
                behavior: { type: 'spread', lifetime: 8000 },
                visuals: { primaryColor: '#ff4500', particles: ['fire', 'smoke'] }
            };
            const fire = new Entity(fireDef, strikeX, strikeY);
            entities.push(fire);
        }
        
        if (strikeCount > 10) {
            clearInterval(stormInterval);
        }
    }, 800);
}

function showDisasterAlert(type, message) {
    // Remove existing alerts
    document.querySelectorAll('.disaster-alert').forEach(el => el.remove());
    
    const alert = document.createElement('div');
    alert.className = `disaster-alert ${type}`;
    alert.innerHTML = `<ion-icon name="warning-outline"></ion-icon> ${message}`;
    document.body.appendChild(alert);
    
    setTimeout(() => {
        alert.style.opacity = '0';
        alert.style.transform = 'translateX(-50%) translateY(-20px)';
        setTimeout(() => alert.remove(), 300);
    }, 3000);
}

// Track deaths
const originalDie = Entity.prototype.die;
Entity.prototype.die = function(cause) {
    totalDeathCount++;
    originalDie.call(this, cause);
};

// =====================================================
// WORLD SAVE/LOAD SYSTEM
// =====================================================
const API_URL = 'api/worlds.php';
let currentWorldId = null;
let currentWorldName = 'New World';
let autoSaveInterval = null;

// Get world ID from URL
function getWorldIdFromURL() {
    const params = new URLSearchParams(window.location.search);
    return params.get('world');
}

// Load world data from server
async function loadWorldData() {
    const worldId = getWorldIdFromURL();
    
    if (!worldId) {
        // No world ID, redirect to world selection
        window.location.href = 'world_selection.php';
        return null;
    }
    
    try {
        const response = await fetch(`${API_URL}?action=load&id=${worldId}`);
        const data = await response.json();
        
        if (data.success && data.world) {
            currentWorldId = data.world.id;
            currentWorldName = data.world.name;
            seed = data.world.seed || Math.random() * 10000;
            dayCount = data.world.dayCount || 1;
            gameTime = data.world.gameTime || 8;
            timeSpeed = data.world.timeSpeed || 1;
            
            // Restore camera if saved
            if (data.world.camera) {
                camera.x = data.world.camera.x || 0;
                camera.y = data.world.camera.y || 0;
                camera.zoom = data.world.camera.zoom || 1;
            }

            loadSavedSpeciesRegistry(data.world.speciesRegistry || {});
            loadSavedWorldRules(data.world.worldRules || []);
            
            // RESTORE ENTITIES from saved data
            if (data.world.entities && data.world.entities.length > 0) {
                console.log(`Loading ${data.world.entities.length} saved entities...`);
                loadSavedEntities(data.world.entities);
            }
            
            // RESTORE TRIBES from saved data
            if (data.world.tribes && data.world.tribes.length > 0) {
                console.log(`Loading ${data.world.tribes.length} saved tribes...`);
                loadSavedTribes(data.world.tribes);
            }
            
            // RESTORE SETTLEMENTS from saved data
            if (data.world.settlements && data.world.settlements.length > 0) {
                console.log(`Loading ${data.world.settlements.length} saved settlements...`);
                loadSavedSettlements(data.world.settlements);
            }
            
            console.log('World loaded:', currentWorldName);
            return data.world;
        } else {
            console.error('Failed to load world:', data.error);
            alert('World not found. Redirecting to world selection.');
            window.location.href = 'world_selection.php';
            return null;
        }
    } catch (error) {
        console.error('Error loading world:', error);
        return null;
    }
}

// Load saved entities from world data
function loadSavedEntities(savedEntities) {
    savedEntities.forEach(savedData => {
        try {
            // Create a definition object from saved data
            const definition = {
                id: savedData.id,
                name: savedData.name || savedData.id,
                category: savedData.category || 'creature',
                bodyPlan: savedData.bodyPlan || savedData.visuals?.bodyPlan,
                habitat: savedData.habitat || savedData.stats?.habitat || [],
                diet: savedData.diet || savedData.stats?.diet || 'omnivore',
                abilities: savedData.abilities || savedData.stats?.abilities || savedData.visuals?.abilities || [],
                traits: savedData.traits || savedData.visuals?.traits || [],
                components: savedData.components || [],
                behavior: savedData.behavior || { type: 'wander', speed: 1 },
                visuals: savedData.visuals || {},
                stats: savedData.stats || null
            };

            const registered = speciesRegistry[normalizeEntityTarget(definition.id)]?.definition;
            const mergedDefinition = registered ? mergeBlueprint(definition, registered) : definition;
            registerSpeciesBlueprint(mergedDefinition);
            
            const entity = new Entity(mergedDefinition, savedData.x, savedData.y);
            
            // Restore entity state
            entity.uid = savedData.uid || entity.uid;
            entity.age = savedData.age || 0;
            entity.gender = savedData.gender || entity.gender;
            entity.dead = savedData.dead || false;
            
            // Restore needs
            if (savedData.needs) {
                entity.needs = savedData.needs;
            }
            
            // Restore brain state
            if (savedData.brain) {
                entity.brain.memory = savedData.brain.memory || entity.brain.memory;
                entity.brain.personality = savedData.brain.personality || entity.brain.personality;
            }
            
            // Restore relationships
            entity.tribe = savedData.tribe || null;
            entity.mate = savedData.mate || null;
            entity.children = savedData.children || [];
            entity.parents = savedData.parents || [];
            
            // Restore technology
            if (savedData.technology) {
                entity.technology = savedData.technology;
            }
            
            // Restore health
            if (savedData.health !== undefined) {
                entity.health = savedData.health;
                entity.maxHealth = savedData.maxHealth || entity.maxHealth;
            }
            
            // RESTORE GENETIC/EVOLUTIONARY DATA
            entity.generation = savedData.generation || 1;
            entity.evolutionaryTraits = savedData.evolutionaryTraits || [];
            
            // Restore special modifiers from evolution
            if (savedData.detectionRange) entity.detectionRange = savedData.detectionRange;
            if (savedData.coldResistance) entity.coldResistance = savedData.coldResistance;
            if (savedData.nightVision) entity.nightVision = savedData.nightVision;
            if (savedData.stealthBonus) entity.stealthBonus = savedData.stealthBonus;
            if (savedData.xpMultiplier) entity.xpMultiplier = savedData.xpMultiplier;
            if (savedData.leadershipBonus) entity.leadershipBonus = savedData.leadershipBonus;
            
            // Only add non-dead entities
            if (!entity.dead) {
                entities.push(entity);
            }
        } catch (e) {
            console.error('Failed to load entity:', e);
        }
    });
    
    console.log(`✓ Loaded ${entities.length} entities`);
}

// Load saved tribes from world data
function loadSavedTribes(savedTribes) {
    savedTribes.forEach(savedData => {
        try {
            // Recreate tribe object manually since we can't call constructor
            const tribe = {
                id: savedData.id,
                name: savedData.name,
                founder: savedData.founder,
                leader: savedData.leader,
                members: savedData.members || [],
                settlements: savedData.settlements || [],
                createdAt: savedData.createdAt,
                resources: savedData.resources || { food: 10, wood: 0, stone: 0, gold: 0 },
                reputation: savedData.reputation || 50,
                color: savedData.color,
                relations: savedData.relations || {},
                warriors: savedData.warriors || [],
                atWar: savedData.atWar || [],
                developmentLevel: savedData.developmentLevel || 1,
                knowledge: savedData.knowledge || [],
                canBuild: savedData.canBuild || false
            };
            
            // Add tribe methods manually
            tribe.update = Tribe.prototype.update;
            tribe.getRelation = Tribe.prototype.getRelation;
            tribe.modifyRelation = Tribe.prototype.modifyRelation;
            tribe.addMember = Tribe.prototype.addMember;
            tribe.removeMember = Tribe.prototype.removeMember;
            tribe.electNewLeader = Tribe.prototype.electNewLeader;
            tribe.getLeader = Tribe.prototype.getLeader;
            tribe.getMemberCount = Tribe.prototype.getMemberCount;
            tribe.checkBuildSettlement = Tribe.prototype.checkBuildSettlement;
            tribe.buildSettlement = Tribe.prototype.buildSettlement;
            tribe.checkTribeEncounters = Tribe.prototype.checkTribeEncounters;
            tribe.handleEncounter = Tribe.prototype.handleEncounter;
            tribe.declareWar = Tribe.prototype.declareWar;
            tribe.makePeace = Tribe.prototype.makePeace;
            tribe.isAtWarWith = Tribe.prototype.isAtWarWith;
            tribe.isAlliedWith = Tribe.prototype.isAlliedWith;
            
            tribes.push(tribe);
        } catch (e) {
            console.error('Failed to load tribe:', e);
        }
    });
    
    console.log(`✓ Loaded ${tribes.length} tribes`);
}

// Load saved settlements from world data
function loadSavedSettlements(savedSettlements) {
    savedSettlements.forEach(savedData => {
        try {
            const settlement = {
                id: savedData.id,
                name: savedData.name,
                tribe: savedData.tribe,
                x: savedData.x,
                y: savedData.y,
                level: savedData.level || 1,
                population: savedData.population || 0,
                buildings: savedData.buildings || []
            };
            
            // Add settlement methods
            settlement.update = Settlement.prototype.update;
            settlement.distanceTo = Settlement.prototype.distanceTo;
            settlement.getLevelName = Settlement.prototype.getLevelName;
            settlement.createBuilding = Settlement.prototype.createBuilding;
            
            settlements.push(settlement);
        } catch (e) {
            console.error('Failed to load settlement:', e);
        }
    });
    
    console.log(`✓ Loaded ${settlements.length} settlements`);
}

// Save world data to server
async function saveWorldData(showNotification = false) {
    if (!currentWorldId) return;
    
    try {
        // Serialize entities for saving
        const serializedEntities = entities
            .filter(e => !e.dead) // Only save living entities
            .map(e => serializeEntity(e));
        
        // Serialize tribes for saving
        const serializedTribes = tribes.map(t => ({
            id: t.id,
            name: t.name,
            founder: t.founder,
            leader: t.leader,
            members: t.members,
            settlements: t.settlements,
            createdAt: t.createdAt,
            resources: t.resources,
            reputation: t.reputation,
            color: t.color,
            relations: t.relations,
            warriors: t.warriors,
            atWar: t.atWar,
            developmentLevel: t.developmentLevel,
            knowledge: t.knowledge || [],
            canBuild: t.canBuild || false
        }));
        
        // Serialize settlements for saving
        const serializedSettlements = settlements.map(s => ({
            id: s.id,
            name: s.name,
            tribe: s.tribe,
            x: s.x,
            y: s.y,
            level: s.level,
            population: s.population,
            buildings: s.buildings
        }));
        
        const saveData = {
            id: currentWorldId,
            name: currentWorldName,
            seed: seed,
            dayCount: dayCount,
            gameTime: gameTime,
            timeSpeed: timeSpeed,
            camera: {
                x: camera.x,
                y: camera.y,
                zoom: camera.zoom
            },
            lastPlayed: new Date().toISOString(),
            
            // SAVE ALL GAME STATE
            entities: serializedEntities,
            tribes: serializedTribes,
            settlements: serializedSettlements,
            speciesRegistry: serializeSpeciesRegistry(),
            worldRules: serializeWorldRules()
        };
        
        const response = await fetch(`${API_URL}?action=save`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(saveData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            console.log(`World saved: ${data.savedEntities || 0} entities, ${data.savedTribes || 0} tribes, ${data.savedSettlements || 0} settlements`);
            if (showNotification) {
                showSaveNotification(data.savedEntities || serializedEntities.length);
            }
        } else {
            console.error('Failed to save world:', data.error);
        }
    } catch (error) {
        console.error('Error saving world:', error);
    }
}

// Serialize entity for saving
function serializeEntity(entity) {
    return {
        // Identity
        id: entity.id,
        uid: entity.uid,
        name: entity.definition?.name || entity.id,
        category: entity.definition?.category || 'creature',
        bodyPlan: entity.bodyPlan || entity.definition?.bodyPlan || entity.definition?.visuals?.bodyPlan,
        habitat: entity.habitat || entity.stats?.habitat || [],
        diet: entity.diet || entity.stats?.diet || 'omnivore',
        abilities: entity.abilities || entity.stats?.abilities || [],
        traits: entity.traits || entity.definition?.visuals?.traits || [],
        components: entity.definition?.components || [],
        
        // Position
        x: entity.x,
        y: entity.y,
        
        // State
        age: entity.age,
        gender: entity.gender,
        dead: entity.dead,
        state: entity.state,
        
        // Needs
        needs: entity.needs,
        
        // Health
        health: entity.health,
        maxHealth: entity.maxHealth,
        
        // Brain (personality is important to preserve)
        brain: {
            memory: entity.brain?.memory || {},
            personality: entity.brain?.personality || {}
        },
        
        // Relationships
        tribe: entity.tribe,
        mate: entity.mate,
        children: entity.children || [],
        parents: entity.parents || [],
        
        // Technology
        technology: entity.technology || null,
        
        // Stats (important for custom entities)
        stats: entity.stats || null,
        
        // GENETIC/EVOLUTIONARY DATA
        generation: entity.generation || 1,
        evolutionaryTraits: entity.evolutionaryTraits || [],
        
        // Special modifiers from evolution
        detectionRange: entity.detectionRange || null,
        coldResistance: entity.coldResistance || null,
        nightVision: entity.nightVision || false,
        stealthBonus: entity.stealthBonus || null,
        xpMultiplier: entity.xpMultiplier || null,
        leadershipBonus: entity.leadershipBonus || null,
        
        // Visuals and behavior for recreation
        behavior: entity.definition?.behavior || { type: 'wander', speed: 1 },
        visuals: entity.definition?.visuals || {}
    };
}

// Show save notification
function showSaveNotification(entityCount = 0) {
    const notif = document.createElement('div');
    notif.className = 'save-notification';
    notif.innerHTML = `<i class="fa-solid fa-check"></i> Dünya Kaydedildi! (${entityCount} varlık)`;
    document.body.appendChild(notif);
    
    setTimeout(() => {
        notif.classList.add('fade-out');
        setTimeout(() => notif.remove(), 300);
    }, 2000);
}

// Start auto-save (every 60 seconds)
function startAutoSave() {
    autoSaveInterval = setInterval(() => {
        saveWorldData(false);
    }, 60000);
}

// Save on page unload
window.addEventListener('beforeunload', () => {
    if (currentWorldId) {
        // Serialize entities for saving
        const serializedEntities = entities
            .filter(e => !e.dead)
            .map(e => serializeEntity(e));
        
        // Serialize tribes
        const serializedTribes = tribes.map(t => ({
            id: t.id, name: t.name, founder: t.founder, leader: t.leader,
            members: t.members, settlements: t.settlements, createdAt: t.createdAt,
            resources: t.resources, reputation: t.reputation, color: t.color,
            relations: t.relations, warriors: t.warriors, atWar: t.atWar,
            developmentLevel: t.developmentLevel, knowledge: t.knowledge || [],
            canBuild: t.canBuild || false
        }));
        
        // Serialize settlements
        const serializedSettlements = settlements.map(s => ({
            id: s.id, name: s.name, tribe: s.tribe, x: s.x, y: s.y,
            level: s.level, population: s.population, buildings: s.buildings
        }));
        
        // Synchronous save attempt with ALL data
        const saveData = {
            id: currentWorldId,
            name: currentWorldName,
            seed: seed,
            dayCount: dayCount,
            gameTime: gameTime,
            timeSpeed: timeSpeed,
            camera: { x: camera.x, y: camera.y, zoom: camera.zoom },
            lastPlayed: new Date().toISOString(),
            entities: serializedEntities,
            tribes: serializedTribes,
            settlements: serializedSettlements,
            speciesRegistry: serializeSpeciesRegistry(),
            worldRules: serializeWorldRules()
        };
        
        navigator.sendBeacon(`${API_URL}?action=save`, JSON.stringify(saveData));
        console.log(`Auto-saved on exit: ${serializedEntities.length} entities`);
    }
});


// =====================================================
// SIMPLEX NOISE
// =====================================================
class SimplexNoise {
    constructor(s = Math.random()) {
        this.p = new Uint8Array(256);
        for (let i = 0; i < 256; i++) this.p[i] = i;
        for (let i = 255; i > 0; i--) {
            s = (s * 16807) % 2147483647;
            const j = Math.floor((s / 2147483647) * (i + 1));
            [this.p[i], this.p[j]] = [this.p[j], this.p[i]];
        }
        this.perm = new Uint8Array(512);
        for (let i = 0; i < 512; i++) this.perm[i] = this.p[i & 255];
    }
    
    noise2D(x, y) {
        const F2 = 0.5 * (Math.sqrt(3) - 1), G2 = (3 - Math.sqrt(3)) / 6;
        const s = (x + y) * F2;
        const i = Math.floor(x + s), j = Math.floor(y + s);
        const t = (i + j) * G2;
        const x0 = x - (i - t), y0 = y - (j - t);
        const i1 = x0 > y0 ? 1 : 0, j1 = x0 > y0 ? 0 : 1;
        const x1 = x0 - i1 + G2, y1 = y0 - j1 + G2;
        const x2 = x0 - 1 + 2 * G2, y2 = y0 - 1 + 2 * G2;
        const ii = i & 255, jj = j & 255;
        const grad = [[1,1],[-1,1],[1,-1],[-1,-1],[1,0],[-1,0],[0,1],[0,-1]];
        const dot = (g, x, y) => g[0] * x + g[1] * y;
        const gi0 = this.perm[ii + this.perm[jj]] % 8;
        const gi1 = this.perm[ii + i1 + this.perm[jj + j1]] % 8;
        const gi2 = this.perm[ii + 1 + this.perm[jj + 1]] % 8;
        let n0 = 0, n1 = 0, n2 = 0;
        let t0 = 0.5 - x0*x0 - y0*y0; if (t0 > 0) { t0 *= t0; n0 = t0*t0*dot(grad[gi0], x0, y0); }
        let t1 = 0.5 - x1*x1 - y1*y1; if (t1 > 0) { t1 *= t1; n1 = t1*t1*dot(grad[gi1], x1, y1); }
        let t2 = 0.5 - x2*x2 - y2*y2; if (t2 > 0) { t2 *= t2; n2 = t2*t2*dot(grad[gi2], x2, y2); }
        return 70 * (n0 + n1 + n2);
    }
    
    octave(x, y, oct, pers) {
        let total = 0, freq = 1, amp = 1, max = 0;
        for (let i = 0; i < oct; i++) { total += this.noise2D(x*freq, y*freq)*amp; max += amp; amp *= pers; freq *= 2; }
        return total / max;
    }
}

// =====================================================
// WORLD GENERATION
// =====================================================
function generateWorld() {
    const pfill = document.getElementById('pfill');
    const noise = new SimplexNoise(seed);
    const noise2 = new SimplexNoise(seed + 1);
    const noise3 = new SimplexNoise(seed + 2);
    
    for (let y = 0; y < MAP_H; y++) {
        heightMap[y] = []; moistureMap[y] = []; tempMap[y] = []; worldMap[y] = [];
    }
    
    pfill.style.width = '20%';
    
    // Height map
    for (let y = 0; y < MAP_H; y++) {
        for (let x = 0; x < MAP_W; x++) {
            let h = noise.octave(x * 0.008, y * 0.008, 6, 0.5);
            h += noise.octave(x * 0.003, y * 0.003, 3, 0.6) * 0.5;
            const edgeX = Math.min(x, MAP_W - x) / (MAP_W * 0.12);
            const edgeY = Math.min(y, MAP_H - y) / (MAP_H * 0.12);
            const edge = Math.min(1, Math.min(edgeX, edgeY));
            h = h * edge - (1 - edge) * 0.5;
            heightMap[y][x] = (h + 1) / 2;
        }
    }
    
    pfill.style.width = '40%';
    
    // Moisture & Temperature
    for (let y = 0; y < MAP_H; y++) {
        for (let x = 0; x < MAP_W; x++) {
            moistureMap[y][x] = (noise2.octave(x * 0.01, y * 0.01, 4, 0.5) + 1) / 2;
            const lat = Math.abs(y - MAP_H / 2) / (MAP_H / 2);
            tempMap[y][x] = Math.max(0, Math.min(1, (1 - lat) + noise3.octave(x * 0.02, y * 0.02, 2, 0.5) * 0.15));
        }
    }
    
    pfill.style.width = '60%';
    
    // Biomes
    for (let y = 0; y < MAP_H; y++) {
        for (let x = 0; x < MAP_W; x++) {
            worldMap[y][x] = getBiome(heightMap[y][x], moistureMap[y][x], tempMap[y][x]);
        }
    }
    
    pfill.style.width = '75%';
    
    // Generate decorations
    generateDecorations();
    generateClouds();
    
    pfill.style.width = '90%';
    
    createWorldCanvas();
    
    pfill.style.width = '100%';
    
    initCamera();
    setTimeout(hideLoader, 200);
}

function getBiome(h, m, t) {
    if (h < 0.35) return 'DEEP_OCEAN';
    if (h < 0.42) return 'OCEAN';
    if (h < 0.48) return 'SHALLOW';
    if (h < 0.52) return 'BEACH';
    if (h > 0.82) return 'MOUNTAIN_PEAK';
    if (h > 0.72) return 'MOUNTAIN';
    if (t < 0.15) return 'SNOW';
    if (t < 0.25) return 'TUNDRA';
    if (t > 0.7 && m < 0.3) return 'DESERT';
    if (t > 0.6 && m < 0.4) return 'SAVANNA';
    if (t > 0.75 && m > 0.6) return 'JUNGLE';
    if (m > 0.55) return h > 0.6 ? 'FOREST_DARK' : 'FOREST';
    return m > 0.4 ? 'GRASS' : 'GRASS_LIGHT';
}

function generateDecorations() {
    decorations = [];
    
    for (let y = 2; y < MAP_H - 2; y += 3) {
        for (let x = 2; x < MAP_W - 2; x += 3) {
            const biome = worldMap[y][x];
            const rnd = ((x * 7 + y * 13 + seed) % 100) / 100;
            
            // Trees
            if ((biome === 'FOREST' || biome === 'FOREST_DARK') && rnd < 0.4) {
                decorations.push({ type: 'tree_pine', x, y, variant: rnd });
            } else if (biome === 'JUNGLE' && rnd < 0.5) {
                decorations.push({ type: 'tree_palm', x, y, variant: rnd });
            } else if ((biome === 'GRASS' || biome === 'GRASS_LIGHT') && rnd < 0.15) {
                decorations.push({ type: 'tree_oak', x, y, variant: rnd });
            } else if (biome === 'SAVANNA' && rnd < 0.08) {
                decorations.push({ type: 'tree_acacia', x, y, variant: rnd });
            }
            // Mountains
            else if (biome === 'MOUNTAIN_PEAK' && rnd < 0.3) {
                decorations.push({ type: 'snow_peak', x, y, variant: rnd });
            } else if (biome === 'MOUNTAIN' && rnd < 0.25) {
                decorations.push({ type: 'rock', x, y, variant: rnd });
            }
            // Desert
            else if (biome === 'DESERT' && rnd < 0.05) {
                decorations.push({ type: 'cactus', x, y, variant: rnd });
            }
            // Snow
            else if (biome === 'SNOW' && rnd < 0.1) {
                decorations.push({ type: 'snow_tree', x, y, variant: rnd });
            }
        }
    }
}

function generateClouds() {
    clouds = [];
    for (let i = 0; i < 15; i++) {
        clouds.push({
            x: Math.random() * MAP_W * PIXEL,
            y: Math.random() * MAP_H * PIXEL * 0.8,
            size: 30 + Math.random() * 50,
            speed: 0.1 + Math.random() * 0.2,
            opacity: 0.3 + Math.random() * 0.3
        });
    }
}

function createWorldCanvas() {
    worldCanvas = document.createElement('canvas');
    worldCanvas.width = MAP_W * PIXEL;
    worldCanvas.height = MAP_H * PIXEL;
    const wctx = worldCanvas.getContext('2d');
    wctx.imageSmoothingEnabled = false;
    
    for (let y = 0; y < MAP_H; y++) {
        for (let x = 0; x < MAP_W; x++) {
            const biome = worldMap[y][x];
            let color = C[biome] || '#ff00ff';
            const v = ((x * 7 + y * 13) % 10) / 150;
            wctx.fillStyle = adjustColor(color, v - 0.03);
            wctx.fillRect(x * PIXEL, y * PIXEL, PIXEL, PIXEL);
        }
    }
}

function adjustColor(hex, amt) {
    const num = parseInt(hex.slice(1), 16);
    let r = Math.max(0, Math.min(255, (num >> 16) + Math.floor(amt * 255)));
    let g = Math.max(0, Math.min(255, ((num >> 8) & 0xff) + Math.floor(amt * 255)));
    let b = Math.max(0, Math.min(255, (num & 0xff) + Math.floor(amt * 255)));
    return `rgb(${r},${g},${b})`;
}

// =====================================================
// TIME SYSTEM
// =====================================================
function updateTime(dt) {
    if (timeSpeed === 0) return;
    
    // 1 game hour = 5 real seconds at 1x speed
    gameTime += (dt / 5000) * timeSpeed;
    
    if (gameTime >= 24) {
        gameTime -= 24;
        dayCount++;
    }
    
    updateTimeUI();
}

function updateTimeUI() {
    const hours = Math.floor(gameTime);
    const mins = Math.floor((gameTime % 1) * 60);
    document.getElementById('timeOfDay').textContent = 
        `${hours.toString().padStart(2, '0')}:${mins.toString().padStart(2, '0')}`;
    document.getElementById('dayCount').textContent = `Day ${dayCount}`;
    
    // Sun/Moon icon
    const sunMoon = document.getElementById('sunMoon');
    if (gameTime >= 6 && gameTime < 20) {
        sunMoon.textContent = '☀️';
    } else {
        sunMoon.textContent = '🌙';
    }
}

function getDaylightColor() {
    const h = gameTime;
    
    // Night: 0-5, 21-24
    // Dawn: 5-7
    // Day: 7-18
    // Dusk: 18-21
    
    if (h >= 7 && h < 18) {
        // Full day
        return { overlay: 'rgba(255, 248, 220, 0.05)', brightness: 1.0 };
    } else if (h >= 5 && h < 7) {
        // Dawn
        const t = (h - 5) / 2;
        return { 
            overlay: `rgba(255, ${150 + t * 100}, ${100 + t * 120}, ${0.15 - t * 0.1})`, 
            brightness: 0.5 + t * 0.5 
        };
    } else if (h >= 18 && h < 21) {
        // Dusk
        const t = (h - 18) / 3;
        return { 
            overlay: `rgba(255, ${200 - t * 100}, ${150 - t * 100}, ${0.1 + t * 0.1})`, 
            brightness: 1.0 - t * 0.5 
        };
    } else {
        // Night
        return { overlay: 'rgba(10, 20, 50, 0.5)', brightness: 0.4 };
    }
}

// =====================================================
// RENDER
// =====================================================
function initCamera() {
    const mw = MAP_W * PIXEL, mh = MAP_H * PIXEL;
    camera.minZoom = Math.max(window.innerWidth / mw, window.innerHeight / mh);
    camera.zoom = camera.minZoom;
    camera.x = (mw * camera.zoom - window.innerWidth) / 2;
    camera.y = (mh * camera.zoom - window.innerHeight) / 2;
}

function hideLoader() {
    const loader = document.getElementById('loader');
    loader.style.opacity = 0;
    loader.style.transition = 'opacity 0.5s';
    setTimeout(() => loader.remove(), 500);
    lastTime = performance.now();
    requestAnimationFrame(gameLoop);
}

function resize() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    if (worldCanvas) initCamera();
}
window.addEventListener('resize', resize);
resize();

function gameLoop(time) {
    const dt = time - lastTime;
    lastTime = time;
    
    animFrame++;
    updateTime(dt);
    updateClouds(dt);
    updateEntities(dt);
    updateCommunities(dt);
    flushTerrainChanges();
    
    // Update population counter (all living creatures)
    updatePopulationCounter();
    
    // Handle screen shake
    if (camera.shakeAmount > 0) {
        camera.shakeAmount *= 0.9;
        camera.shakeX = (Math.random() - 0.5) * camera.shakeAmount;
        camera.shakeY = (Math.random() - 0.5) * camera.shakeAmount;
    } else {
        camera.shakeX = 0;
        camera.shakeY = 0;
    }
    
    render();
    
    requestAnimationFrame(gameLoop);
}

// Update population counter UI
function updatePopulationCounter() {
    // Population - all living creatures
    const popElement = document.getElementById('popCount');
    if (popElement) {
        const livingCreatures = entities.filter(e => e.isCreature && !e.dead).length;
        popElement.textContent = livingCreatures;
    }
    
    // Tribe count
    const tribeElement = document.getElementById('tribeCount');
    if (tribeElement) {
        tribeElement.textContent = tribes.length;
    }
    
    // Settlement count
    const settlementElement = document.getElementById('settlementCount');
    if (settlementElement) {
        settlementElement.textContent = settlements.length;
    }
}

function updateClouds(dt) {
    clouds.forEach(c => {
        c.x += c.speed * timeSpeed * (dt / 16);
        if (c.x > MAP_W * PIXEL + c.size) c.x = -c.size;
    });
}

function render() {
    if (!worldCanvas) return;
    
    ctx.imageSmoothingEnabled = false;
    
    const daylight = getDaylightColor();
    
    // Apply screen shake
    const shakeX = camera.shakeX || 0;
    const shakeY = camera.shakeY || 0;
    
    // Background
    const bgColor = gameTime >= 6 && gameTime < 20 ? '#1a3050' : '#050a15';
    ctx.fillStyle = bgColor;
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    
    const z = camera.zoom;
    const w = worldCanvas.width * z;
    const h = worldCanvas.height * z;
    
    // Draw base world with shake
    ctx.drawImage(worldCanvas, -camera.x + shakeX, -camera.y + shakeY, w, h);
    
    // Water animation
    drawWaterAnimation();
    
    // Draw decorations
    drawDecorations();
    
    // Draw entities (before clouds for depth)
    renderEntities();
    
    // Draw community info (settlements, tribe markers)
    renderCommunityInfo();
    
    // Draw clouds
    drawClouds();
    
    // Day/night overlay
    ctx.fillStyle = daylight.overlay;
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    
    // Stars at night
    if (gameTime < 5 || gameTime >= 21) {
        drawStars();
    }
    
    // Vignette
    const vg = ctx.createRadialGradient(
        canvas.width/2, canvas.height/2, canvas.height * 0.4,
        canvas.width/2, canvas.height/2, canvas.height
    );
    vg.addColorStop(0, 'rgba(0,0,0,0)');
    vg.addColorStop(1, 'rgba(0,10,20,0.6)');
    ctx.fillStyle = vg;
    ctx.fillRect(0, 0, canvas.width, canvas.height);
}

function drawWaterAnimation() {
    const z = camera.zoom;
    if (z < 1.5) return;
    
    const viewL = camera.x / z / PIXEL - 5;
    const viewR = (camera.x + canvas.width) / z / PIXEL + 5;
    const viewT = camera.y / z / PIXEL - 5;
    const viewB = (camera.y + canvas.height) / z / PIXEL + 5;
    
    const wave = Math.sin(animFrame * 0.05) * 0.5 + 0.5;
    
    for (let y = Math.max(0, Math.floor(viewT)); y < Math.min(MAP_H, viewB); y++) {
        for (let x = Math.max(0, Math.floor(viewL)); x < Math.min(MAP_W, viewR); x++) {
            const biome = worldMap[y]?.[x];
            if (biome === 'OCEAN' || biome === 'SHALLOW') {
                const waveOffset = Math.sin((x + y) * 0.3 + animFrame * 0.08) * 0.5 + 0.5;
                if (waveOffset > 0.7) {
                    const sx = x * PIXEL * z - camera.x;
                    const sy = y * PIXEL * z - camera.y;
                    ctx.fillStyle = biome === 'SHALLOW' ? 'rgba(100,180,255,0.3)' : 'rgba(60,140,200,0.2)';
                    ctx.fillRect(sx, sy, PIXEL * z * 0.5, PIXEL * z * 0.3);
                }
            }
        }
    }
}

function drawDecorations() {
    const z = camera.zoom;
    if (z < 0.8) return;
    
    const viewL = camera.x / z / PIXEL - 10;
    const viewR = (camera.x + canvas.width) / z / PIXEL + 10;
    const viewT = camera.y / z / PIXEL - 10;
    const viewB = (camera.y + canvas.height) / z / PIXEL + 10;
    
    const sway = Math.sin(animFrame * 0.03) * 0.5;
    
    decorations.forEach(d => {
        if (d.x < viewL || d.x > viewR || d.y < viewT || d.y > viewB) return;
        
        const sx = d.x * PIXEL * z - camera.x;
        const sy = d.y * PIXEL * z - camera.y;
        const size = PIXEL * z;
        
        switch (d.type) {
            case 'tree_pine':
                // Trunk
                ctx.fillStyle = '#3d2817';
                ctx.fillRect(sx + size * 0.35, sy + size * 0.5, size * 0.3, size * 0.5);
                // Layers with sway
                const swayX = sway * size * 0.05;
                ctx.fillStyle = '#1a4020';
                ctx.beginPath();
                ctx.moveTo(sx + size * 0.5 + swayX, sy);
                ctx.lineTo(sx + size * 0.1, sy + size * 0.4);
                ctx.lineTo(sx + size * 0.9, sy + size * 0.4);
                ctx.fill();
                ctx.fillStyle = '#2a5530';
                ctx.beginPath();
                ctx.moveTo(sx + size * 0.5 + swayX * 0.7, sy + size * 0.15);
                ctx.lineTo(sx + size * 0.15, sy + size * 0.55);
                ctx.lineTo(sx + size * 0.85, sy + size * 0.55);
                ctx.fill();
                break;
                
            case 'tree_oak':
                ctx.fillStyle = '#4a3520';
                ctx.fillRect(sx + size * 0.4, sy + size * 0.55, size * 0.2, size * 0.45);
                ctx.fillStyle = '#2d6a30';
                ctx.beginPath();
                ctx.arc(sx + size * 0.5 + sway * size * 0.03, sy + size * 0.35, size * 0.4, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillStyle = '#3a8a40';
                ctx.beginPath();
                ctx.arc(sx + size * 0.4, sy + size * 0.3, size * 0.25, 0, Math.PI * 2);
                ctx.fill();
                break;
                
            case 'tree_palm':
                ctx.fillStyle = '#5a4030';
                ctx.fillRect(sx + size * 0.45, sy + size * 0.3, size * 0.1, size * 0.7);
                // Palm fronds
                ctx.fillStyle = '#2a7030';
                for (let i = 0; i < 5; i++) {
                    const angle = (i / 5) * Math.PI * 2 + sway * 0.1;
                    ctx.save();
                    ctx.translate(sx + size * 0.5, sy + size * 0.25);
                    ctx.rotate(angle);
                    ctx.fillRect(-size * 0.05, 0, size * 0.1, size * 0.4);
                    ctx.restore();
                }
                break;
                
            case 'tree_acacia':
                ctx.fillStyle = '#4a3020';
                ctx.fillRect(sx + size * 0.45, sy + size * 0.4, size * 0.1, size * 0.6);
                ctx.fillStyle = '#5a7030';
                ctx.fillRect(sx + size * 0.1, sy + size * 0.2, size * 0.8, size * 0.15);
                ctx.fillRect(sx + size * 0.2, sy + size * 0.1, size * 0.6, size * 0.1);
                break;
                
            case 'rock':
                ctx.fillStyle = '#5a5a6a';
                ctx.fillRect(sx + size * 0.2, sy + size * 0.4, size * 0.6, size * 0.5);
                ctx.fillStyle = '#7a7a8a';
                ctx.fillRect(sx + size * 0.25, sy + size * 0.35, size * 0.4, size * 0.3);
                break;
                
            case 'snow_peak':
                ctx.fillStyle = '#9a9aaa';
                ctx.beginPath();
                ctx.moveTo(sx + size * 0.5, sy + size * 0.1);
                ctx.lineTo(sx + size * 0.1, sy + size * 0.9);
                ctx.lineTo(sx + size * 0.9, sy + size * 0.9);
                ctx.fill();
                ctx.fillStyle = '#ffffff';
                ctx.beginPath();
                ctx.moveTo(sx + size * 0.5, sy + size * 0.1);
                ctx.lineTo(sx + size * 0.3, sy + size * 0.4);
                ctx.lineTo(sx + size * 0.7, sy + size * 0.4);
                ctx.fill();
                break;
                
            case 'cactus':
                ctx.fillStyle = '#3a7035';
                ctx.fillRect(sx + size * 0.4, sy + size * 0.2, size * 0.2, size * 0.7);
                ctx.fillRect(sx + size * 0.2, sy + size * 0.35, size * 0.2, size * 0.1);
                ctx.fillRect(sx + size * 0.2, sy + size * 0.25, size * 0.1, size * 0.2);
                ctx.fillRect(sx + size * 0.6, sy + size * 0.45, size * 0.2, size * 0.1);
                ctx.fillRect(sx + size * 0.7, sy + size * 0.35, size * 0.1, size * 0.2);
                break;
                
            case 'snow_tree':
                ctx.fillStyle = '#3d2817';
                ctx.fillRect(sx + size * 0.4, sy + size * 0.6, size * 0.2, size * 0.4);
                ctx.fillStyle = '#e8f0f8';
                ctx.beginPath();
                ctx.moveTo(sx + size * 0.5, sy + size * 0.1);
                ctx.lineTo(sx + size * 0.2, sy + size * 0.65);
                ctx.lineTo(sx + size * 0.8, sy + size * 0.65);
                ctx.fill();
                break;
        }
    });
}

function drawClouds() {
    const z = camera.zoom;
    const daylight = getDaylightColor();
    const alpha = (gameTime >= 6 && gameTime < 20) ? 0.4 : 0.2;
    
    clouds.forEach(c => {
        const sx = c.x * z - camera.x;
        const sy = c.y * z - camera.y;
        const size = c.size * z;
        
        if (sx > -size && sx < canvas.width + size && sy > -size && sy < canvas.height + size) {
            ctx.fillStyle = `rgba(255, 255, 255, ${c.opacity * alpha})`;
            ctx.beginPath();
            ctx.arc(sx, sy, size * 0.4, 0, Math.PI * 2);
            ctx.arc(sx + size * 0.3, sy - size * 0.1, size * 0.35, 0, Math.PI * 2);
            ctx.arc(sx + size * 0.6, sy, size * 0.3, 0, Math.PI * 2);
            ctx.arc(sx + size * 0.3, sy + size * 0.1, size * 0.25, 0, Math.PI * 2);
            ctx.fill();
        }
    });
}

function drawStars() {
    const starAlpha = gameTime < 5 ? 0.8 : Math.max(0, (24 - gameTime) / 3 * 0.8);
    
    for (let i = 0; i < 50; i++) {
        const sx = ((i * 127 + seed) % canvas.width);
        const sy = ((i * 89 + seed * 2) % (canvas.height * 0.6));
        const twinkle = Math.sin(animFrame * 0.1 + i) * 0.3 + 0.7;
        
        ctx.fillStyle = `rgba(255, 255, 255, ${starAlpha * twinkle})`;
        ctx.fillRect(sx, sy, 2, 2);
    }
}

// =====================================================
// CONTROLS
// =====================================================
let dragging = false, lastM = { x: 0, y: 0 };

canvas.addEventListener('mousedown', e => { dragging = true; lastM = { x: e.clientX, y: e.clientY }; });
window.addEventListener('mouseup', () => dragging = false);
window.addEventListener('mousemove', e => {
    if (!dragging) return;
    camera.x -= e.clientX - lastM.x;
    camera.y -= e.clientY - lastM.y;
    clampCamera();
    lastM = { x: e.clientX, y: e.clientY };
});

canvas.addEventListener('wheel', e => {
    e.preventDefault();
    const factor = e.deltaY > 0 ? 0.9 : 1.1;
    const oldZ = camera.zoom;
    camera.zoom = Math.max(camera.minZoom, Math.min(camera.maxZoom, camera.zoom * factor));
    camera.x = (camera.x + e.clientX) * (camera.zoom / oldZ) - e.clientX;
    camera.y = (camera.y + e.clientY) * (camera.zoom / oldZ) - e.clientY;
    clampCamera();
});

function clampCamera() {
    const maxX = Math.max(0, worldCanvas.width * camera.zoom - canvas.width);
    const maxY = Math.max(0, worldCanvas.height * camera.zoom - canvas.height);
    camera.x = Math.max(0, Math.min(maxX, camera.x));
    camera.y = Math.max(0, Math.min(maxY, camera.y));
}

// Touch
canvas.addEventListener('touchstart', e => {
    if (e.touches.length === 1) { dragging = true; lastM = { x: e.touches[0].clientX, y: e.touches[0].clientY }; }
});
canvas.addEventListener('touchmove', e => {
    e.preventDefault();
    if (dragging && e.touches.length === 1) {
        camera.x -= e.touches[0].clientX - lastM.x;
        camera.y -= e.touches[0].clientY - lastM.y;
        clampCamera();
        lastM = { x: e.touches[0].clientX, y: e.touches[0].clientY };
    }
});
canvas.addEventListener('touchend', () => dragging = false);

// Time controls
document.querySelectorAll('.time-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.time-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        timeSpeed = parseInt(btn.dataset.speed);
    });
});

// =====================================================
// AMBIENT MUSIC SYSTEM - Enhanced Chill Version
// =====================================================
class AmbientMusic {
    constructor() {
        this.ctx = null;
        this.isPlaying = false;
        this.volume = 0.5;
        this.masterGain = null;
        this.nodes = [];
        this.intervals = [];
    }
    
    async init() {
        if (this.ctx) {
            if (this.ctx.state === 'suspended') {
                await this.ctx.resume();
            }
            return;
        }
        this.ctx = new (window.AudioContext || window.webkitAudioContext)();
        
        if (this.ctx.state === 'suspended') {
            await this.ctx.resume();
        }
        
        this.masterGain = this.ctx.createGain();
        this.masterGain.gain.value = this.volume;
        this.masterGain.connect(this.ctx.destination);
        
        console.log('AudioContext initialized, state:', this.ctx.state);
    }
    
    async start() {
        await this.init();
        if (this.isPlaying) return;
        this.isPlaying = true;
        
        console.log('Starting chill ambient music...');
        
        this.playDreamPad();
        this.playChillMelody();
        this.playSubBass();
        this.playAtmosphere();
        this.playShimmer();
        
        document.getElementById('audioBtn').classList.add('playing');
    }
    
    stop() {
        this.isPlaying = false;
        this.nodes.forEach(n => { try { n.stop(); } catch(e) {} });
        this.nodes = [];
        this.intervals.forEach(i => clearInterval(i));
        this.intervals = [];
        document.getElementById('audioBtn').classList.remove('playing');
        console.log('Music stopped');
    }
    
    setVolume(v) {
        this.volume = v;
        if (this.masterGain) {
            this.masterGain.gain.setTargetAtTime(v, this.ctx.currentTime, 0.1);
        }
    }
    
    // Rich, warm pad sound
    playDreamPad() {
        // Dreamy chord - C major with extensions (Cmaj7add9)
        const chordFreqs = [
            65.41,   // C2 - deep root
            130.81,  // C3
            164.81,  // E3
            196.00,  // G3
            246.94,  // B3
            293.66   // D4 (add9)
        ];
        
        chordFreqs.forEach((freq, i) => {
            // Main oscillator
            const osc = this.ctx.createOscillator();
            const gain = this.ctx.createGain();
            const filter = this.ctx.createBiquadFilter();
            
            osc.type = 'sine';
            osc.frequency.value = freq;
            
            filter.type = 'lowpass';
            filter.frequency.value = 800 + i * 100;
            filter.Q.value = 1;
            
            // Lower notes quieter, higher notes slightly louder
            gain.gain.value = 0.08 - (i * 0.005);
            
            osc.connect(filter);
            filter.connect(gain);
            gain.connect(this.masterGain);
            osc.start();
            this.nodes.push(osc);
            
            // Slow LFO for gentle detuning
            const lfo = this.ctx.createOscillator();
            const lfoG = this.ctx.createGain();
            lfo.frequency.value = 0.05 + Math.random() * 0.05;
            lfoG.gain.value = freq * 0.008;
            lfo.connect(lfoG);
            lfoG.connect(osc.frequency);
            lfo.start();
            this.nodes.push(lfo);
            
            // Second detuned oscillator for richness
            const osc2 = this.ctx.createOscillator();
            const gain2 = this.ctx.createGain();
            osc2.type = 'sine';
            osc2.frequency.value = freq * 1.002; // Slightly detuned
            gain2.gain.value = 0.04;
            osc2.connect(filter);
            gain2.connect(this.masterGain);
            osc2.start();
            this.nodes.push(osc2);
        });
    }
    
    // Gentle piano-like melody
    playChillMelody() {
        // Pentatonic scale - always sounds pleasant
        const notes = [
            261.63,  // C4
            293.66,  // D4
            329.63,  // E4
            392.00,  // G4
            440.00,  // A4
            523.25,  // C5
            587.33,  // D5
            659.25   // E5
        ];
        
        let lastNoteIndex = 0;
        
        const playNote = () => {
            if (!this.isPlaying || !this.ctx) return;
            
            // Move to adjacent notes for more musical feel
            const direction = Math.random() > 0.5 ? 1 : -1;
            const step = Math.floor(Math.random() * 3);
            lastNoteIndex = Math.max(0, Math.min(notes.length - 1, lastNoteIndex + direction * step));
            
            const freq = notes[lastNoteIndex];
            
            const osc = this.ctx.createOscillator();
            const gain = this.ctx.createGain();
            const filter = this.ctx.createBiquadFilter();
            
            osc.type = 'triangle';
            osc.frequency.value = freq;
            
            filter.type = 'lowpass';
            filter.frequency.value = 2000;
            
            const now = this.ctx.currentTime;
            gain.gain.setValueAtTime(0, now);
            gain.gain.linearRampToValueAtTime(0.08, now + 0.1);
            gain.gain.exponentialRampToValueAtTime(0.001, now + 3);
            
            osc.connect(filter);
            filter.connect(gain);
            gain.connect(this.masterGain);
            osc.start();
            osc.stop(now + 3.5);
            
            // Add subtle harmonic
            const osc2 = this.ctx.createOscillator();
            const gain2 = this.ctx.createGain();
            osc2.type = 'sine';
            osc2.frequency.value = freq * 2; // Octave up
            gain2.gain.setValueAtTime(0, now);
            gain2.gain.linearRampToValueAtTime(0.02, now + 0.1);
            gain2.gain.exponentialRampToValueAtTime(0.001, now + 2);
            osc2.connect(gain2);
            gain2.connect(this.masterGain);
            osc2.start();
            osc2.stop(now + 2.5);
        };
        
        // Play first note after a short delay
        setTimeout(() => playNote(), 2000);
        
        // Random intervals between 2-5 seconds
        const scheduleNext = () => {
            if (!this.isPlaying) return;
            const delay = 2000 + Math.random() * 3000;
            const timeout = setTimeout(() => {
                if (Math.random() > 0.3) playNote();
                scheduleNext();
            }, delay);
            this.intervals.push(timeout);
        };
        scheduleNext();
    }
    
    // Deep sub bass
    playSubBass() {
        const osc = this.ctx.createOscillator();
        const gain = this.ctx.createGain();
        const filter = this.ctx.createBiquadFilter();
        
        osc.type = 'sine';
        osc.frequency.value = 55; // A1 - very low
        
        filter.type = 'lowpass';
        filter.frequency.value = 100;
        
        gain.gain.value = 0.15;
        
        osc.connect(filter);
        filter.connect(gain);
        gain.connect(this.masterGain);
        osc.start();
        this.nodes.push(osc);
        
        // Slow pulse
        const lfo = this.ctx.createOscillator();
        const lfoG = this.ctx.createGain();
        lfo.frequency.value = 0.08;
        lfoG.gain.value = 0.05;
        lfo.connect(lfoG);
        lfoG.connect(gain.gain);
        lfo.start();
        this.nodes.push(lfo);
    }
    
    // Ambient atmosphere/wind
    playAtmosphere() {
        const bufferSize = 4 * this.ctx.sampleRate;
        const buf = this.ctx.createBuffer(1, bufferSize, this.ctx.sampleRate);
        const data = buf.getChannelData(0);
        
        // Smoother noise
        let lastVal = 0;
        for (let i = 0; i < bufferSize; i++) {
            const white = Math.random() * 2 - 1;
            lastVal = (lastVal + white * 0.1) * 0.99;
            data[i] = lastVal * 10;
        }
        
        const noise = this.ctx.createBufferSource();
        noise.buffer = buf;
        noise.loop = true;
        
        const filter = this.ctx.createBiquadFilter();
        filter.type = 'bandpass';
        filter.frequency.value = 400;
        filter.Q.value = 0.5;
        
        const gain = this.ctx.createGain();
        gain.gain.value = 0.03;
        
        noise.connect(filter);
        filter.connect(gain);
        gain.connect(this.masterGain);
        noise.start();
        this.nodes.push(noise);
        
        // Slowly modulate filter for movement
        const modulate = () => {
            if (this.isPlaying && this.ctx) {
                filter.frequency.setTargetAtTime(
                    200 + Math.random() * 400,
                    this.ctx.currentTime,
                    4
                );
            }
        };
        modulate();
        const interval = setInterval(modulate, 5000);
        this.intervals.push(interval);
    }
    
    // High frequency shimmer
    playShimmer() {
        const playShimmerNote = () => {
            if (!this.isPlaying || !this.ctx) return;
            
            const freq = 1000 + Math.random() * 2000;
            const osc = this.ctx.createOscillator();
            const gain = this.ctx.createGain();
            const filter = this.ctx.createBiquadFilter();
            
            osc.type = 'sine';
            osc.frequency.value = freq;
            
            filter.type = 'highpass';
            filter.frequency.value = 800;
            
            const now = this.ctx.currentTime;
            gain.gain.setValueAtTime(0, now);
            gain.gain.linearRampToValueAtTime(0.015, now + 0.5);
            gain.gain.exponentialRampToValueAtTime(0.001, now + 4);
            
            osc.connect(filter);
            filter.connect(gain);
            gain.connect(this.masterGain);
            osc.start();
            osc.stop(now + 5);
        };
        
        // Random shimmer every 3-8 seconds
        const scheduleShimmer = () => {
            if (!this.isPlaying) return;
            const delay = 3000 + Math.random() * 5000;
            const timeout = setTimeout(() => {
                if (Math.random() > 0.4) playShimmerNote();
                scheduleShimmer();
            }, delay);
            this.intervals.push(timeout);
        };
        setTimeout(scheduleShimmer, 4000);
    }
}

const ambientMusic = new AmbientMusic();

document.getElementById('audioBtn').addEventListener('click', async () => {
    if (ambientMusic.isPlaying) {
        ambientMusic.stop();
    } else {
        await ambientMusic.start();
    }
});

document.getElementById('volumeSlider').addEventListener('input', (e) => {
    ambientMusic.setVolume(e.target.value / 100);
});

// =====================================================
// START
// =====================================================
async function initGame() {
    // Load world data from server
    await loadWorldData();
    
    // Generate world with loaded seed
    generateWorld();
    
    // Start auto-save
    startAutoSave();
    
    // Update time control buttons to match loaded state
    document.querySelectorAll('.time-btn').forEach(btn => {
        btn.classList.remove('active');
        if (parseInt(btn.dataset.speed) === timeSpeed) {
            btn.classList.add('active');
        }
    });
    
    // Setup AI input handlers
    const aiInput = document.getElementById('aiInput');
    const aiSubmit = document.getElementById('aiSubmit');
    
    aiInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            processAICommand(aiInput.value);
        }
    });
    
    aiSubmit.addEventListener('click', () => {
        processAICommand(aiInput.value);
    });
    
    // Setup inventory system
    setupInventory();
    
    // Setup AI Brain panel
    setupBrainPanel();
    
    // Setup World Stats panel
    setupStatsPanel();
    
    // Setup Entity Detail panel
    setupEntityDetailPanel();
    
    // Setup Minimap
    setupMinimap();
    
    // Canvas click for entity selection (with drag detection)
    let clickStartPos = null;
    let clickStartTime = 0;
    
    canvas.addEventListener('mousedown', (e) => {
        clickStartPos = { x: e.clientX, y: e.clientY };
        clickStartTime = Date.now();
    });
    
    canvas.addEventListener('mouseup', (e) => {
        if (!clickStartPos) return;
        
        const dx = Math.abs(e.clientX - clickStartPos.x);
        const dy = Math.abs(e.clientY - clickStartPos.y);
        const dt = Date.now() - clickStartTime;
        
        // Consider it a click if moved less than 5px and less than 300ms
        if (dx < 5 && dy < 5 && dt < 300) {
            // Priority order: Disaster > Placement > Entity Selection
            if (disasterTargetingMode) {
                handleDisasterClick(e.clientX, e.clientY);
            } else if (placementMode && selectedEntity) {
                placeEntityAt(e.clientX, e.clientY);
            } else {
                handleEntityClick(e.clientX, e.clientY);
            }
        }
        
        clickStartPos = null;
    });
    
    // ESC key handler for canceling modes
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (disasterTargetingMode) {
                cancelDisasterMode();
            } else if (placementMode) {
                cancelPlacement();
            } else {
                hideEntityDetail();
            }
        }
    });
    
    // Start population protection system
    console.log('Dreamverse initialized! Features: Stats, Entity Details, Mouse-Targeted Disasters, Minimap!');
}

// =====================================================
// MINIMAP SYSTEM
// =====================================================
let minimapVisible = false;
let minimapCanvas, minimapCtx;

function setupMinimap() {
    minimapCanvas = document.getElementById('minimapCanvas');
    minimapCtx = minimapCanvas.getContext('2d');
    
    // Toggle button
    document.getElementById('minimapToggle').addEventListener('click', toggleMinimap);
    
    // Click on minimap to navigate
    minimapCanvas.addEventListener('click', (e) => {
        const rect = minimapCanvas.getBoundingClientRect();
        const clickX = e.clientX - rect.left;
        const clickY = e.clientY - rect.top;
        
        // Convert to world coordinates
        const worldX = (clickX / minimapCanvas.width) * (MAP_W * PIXEL);
        const worldY = (clickY / minimapCanvas.height) * (MAP_H * PIXEL);
        
        // Center camera on this position
        camera.x = worldX * camera.zoom - canvas.width / 2;
        camera.y = worldY * camera.zoom - canvas.height / 2;
        clampCamera();
    });
    
    // Initial render
    renderMinimap();
}

function toggleMinimap() {
    minimapVisible = !minimapVisible;
    document.getElementById('minimapContainer').style.display = minimapVisible ? 'block' : 'none';
    if (minimapVisible) renderMinimap();
}

function renderMinimap() {
    if (!minimapVisible || !minimapCtx || !worldCanvas) return;
    
    // Draw scaled world
    minimapCtx.drawImage(worldCanvas, 0, 0, minimapCanvas.width, minimapCanvas.height);
    
    // Draw entity dots
    entities.forEach(e => {
        if (e.dead) return;
        
        const mx = (e.x / (MAP_W * PIXEL)) * minimapCanvas.width;
        const my = (e.y / (MAP_H * PIXEL)) * minimapCanvas.height;
        
        if (e.isCreature) {
            // Color by species
            const colors = {
                'human': '#FFD700',
                'lion': '#FF8C00',
                'cow': '#8B4513',
                'sheep': '#FFFFFF',
                'wolf': '#808080',
                'bear': '#8B4513',
                'fish': '#4169E1'
            };
            minimapCtx.fillStyle = colors[e.id] || '#00ff00';
            minimapCtx.fillRect(mx - 1, my - 1, 2, 2);
        } else if (e.definition?.category === 'structure') {
            minimapCtx.fillStyle = '#888888';
            minimapCtx.fillRect(mx - 2, my - 2, 4, 4);
        }
    });
    
    // Draw viewport rectangle
    const vpX = (camera.x / camera.zoom / (MAP_W * PIXEL)) * minimapCanvas.width;
    const vpY = (camera.y / camera.zoom / (MAP_H * PIXEL)) * minimapCanvas.height;
    const vpW = (canvas.width / camera.zoom / (MAP_W * PIXEL)) * minimapCanvas.width;
    const vpH = (canvas.height / camera.zoom / (MAP_H * PIXEL)) * minimapCanvas.height;
    
    minimapCtx.strokeStyle = '#00bcd4';
    minimapCtx.lineWidth = 2;
    minimapCtx.strokeRect(vpX, vpY, vpW, vpH);
}

// Update minimap periodically
setInterval(() => {
    if (minimapVisible) renderMinimap();
}, 1000);



// Start the game
initGame();

// =====================================================
// AUTO-START MUSIC ON FIRST INTERACTION
// =====================================================
let musicStarted = false;

async function tryStartMusic() {
    if (musicStarted) return;
    musicStarted = true;
    
    // Small delay to ensure AudioContext is ready
    setTimeout(async () => {
        try {
            await ambientMusic.start();
            console.log('Background music started automatically');
        } catch (e) {
            console.log('Could not start music:', e);
            musicStarted = false;
        }
    }, 500);
}

// Start music on first user interaction
['click', 'touchstart', 'keydown', 'wheel', 'mousedown'].forEach(event => {
    document.addEventListener(event, tryStartMusic, { once: true, passive: true });
});

// =====================================================
// ENTITY PROMPT SYSTEM
// =====================================================
async function applyEntityPrompt(uid) {
    const input = document.getElementById('entityPromptInput');
    const prompt = input.value.trim();
    if (!prompt) return;
    
    const entity = entities.find(e => e.uid === uid);
    if (!entity) return;
    
    // Show loading
    const btn = input.nextElementSibling;
    const originalIcon = btn.innerHTML;
    btn.innerHTML = '<ion-icon name="hourglass-outline"></ion-icon>';
    input.disabled = true;
    
    try {
        console.log(`Applying prompt to ${entity.name}: ${prompt}`);
        
        // Use existing AI API or simulate local logic if simple
        // For now, we simulate simple logic to satisfy the immediate request
        // while also preparing the API call structure
        
        // Check for specific keywords to modifying stats immediately (Client-side simulation)
        let applied = false;
        const promptLower = prompt.toLowerCase();
        
        if (promptLower.includes('human intellig') || promptLower.includes('insan zeka')) {
            entity.stats.intelligence = Math.max(entity.stats.intelligence, 9);
            if (!entity.technology) entity.technology = { level: 1, tools: [] };
             if (!entity.evolutionaryTraits.includes('intelligent_brain')) {
                entity.evolutionaryTraits.push('intelligent_brain');
            }
            applied = true;
        }
        
        if (promptLower.includes('strong') || promptLower.includes('güçlü')) {
            entity.stats.strength += 5;
            applied = true;
        }
        
        if (promptLower.includes('fast') || promptLower.includes('hızlı')) {
            entity.stats.speed += 0.5;
            applied = true;
        }
        
        if (promptLower.includes('immortal') || promptLower.includes('ölümsüz')) {
            entity.stats.lifespan = 99999;
            applied = true;
        }

        // Also call API for complex requests (if supported)
        /*
        const response = await fetch(AI_API, { ... });
        */
        
        // Show success
        input.value = '';
        btn.innerHTML = '<ion-icon name="checkmark-outline"></ion-icon>';
        
        // Refresh panel
        showEntityDetail(entity);
        
    } catch (error) {
        console.error('Error applying prompt:', error);
        btn.innerHTML = '<ion-icon name="alert-outline"></ion-icon>';
    }
    
    // Reset UI
    setTimeout(() => {
        btn.innerHTML = originalIcon;
        input.disabled = false;
        input.focus();
    }, 2000);
}
    </script>

    <!-- Save notification and button styles -->
    <style>
        .save-notification {
            position: fixed;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(10, 20, 30, 0.95);
            border: 1px solid #00bcd4;
            color: #00bcd4;
            padding: 12px 24px;
            border-radius: 10px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 1000;
            animation: slideUp 0.3s ease-out;
        }
        
        .save-notification.fade-out {
            animation: fadeOut 0.3s ease-out forwards;
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateX(-50%) translateY(20px); }
            to { opacity: 1; transform: translateX(-50%) translateY(0); }
        }
        
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        
        .save-btn {
            width: 40px;
            height: 40px;
            background: rgba(10, 20, 30, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: #888;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.1rem;
            transition: all 0.2s;
        }
        
        .save-btn:hover {
            color: #00bcd4;
            border-color: #00bcd4;
            background: rgba(0, 188, 212, 0.15);
        }
        
        .back-btn {
            position: absolute;
            top: 15px;
            left: 80px;
            width: 40px;
            height: 40px;
            background: rgba(10, 20, 30, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: #888;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.2s;
            text-decoration: none;
            pointer-events: auto;
        }
        
        .back-btn:hover {
            color: #fff;
            border-color: rgba(255,255,255,0.3);
        }
    </style>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</body>
</html>
