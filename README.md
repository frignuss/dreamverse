# Dream Verse

Experimental god-game sandbox where players create a world, spawn creatures, issue natural-language commands, trigger disasters, and watch entities form communities, technologies, tribes, and settlements.

## Status

Work in progress. The simulation loop, entity system, world selection, AI command API, interaction rules, and Roblox/Rojo prototype are present, but the project still needs gameplay balancing, persistence polish, and production API hardening.

## Highlights

- Pixel-world simulation with biomes, terrain mutation, inventory, disasters, and entity placement.
- Entity behavior engine for needs, interactions, traits, transformations, communication, combat, and consumption.
- AI command pipeline for modifying species, applying world rules, teaching entities, and terraforming.
- JSON-driven sprite/entity metadata and interaction rules.
- World save/load API for local JSON persistence.
- Included Roblox/Rojo prototype for a related civilization sandbox concept.

## Tech Stack

PHP, JavaScript, Canvas, JSON data files, OpenRouter-compatible AI API, Roblox Lua, Rojo.

## Running Locally

1. Copy .env.example to .env and add an AI API key if you want natural-language commands.
2. Serve the folder through Apache/XAMPP.
3. Open index.php, create a world, and continue into game.php.
4. For the Roblox prototype, install Rojo separately and run it from oblox-god-simulator.

## Roadmap

- Replace ad-hoc JSON storage with a safer persistence layer.
- Expand tutorial/onboarding for simulation controls.
- Add tests around AI command parsing and interaction rules.
- Balance disasters, tribe formation, and technology progression.
