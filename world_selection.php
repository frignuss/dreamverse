<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dream Verse - Select World</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <canvas id="bg-canvas"></canvas>

    <nav>
        <a href="index.php" class="brand">
            <span>D</span><span>R</span><span>E</span><span>A</span><span>M</span>
            &nbsp;
            <span>V</span><span>E</span><span>R</span><span>S</span><span>E</span>
        </a>
        <div class="nav-links">
            <a href="#">Manifesto</a>
            <a href="#">Engine</a>
            <a href="index.php">Logout</a>
        </div>
    </nav>

    <main class="world-selection-container">
        <header class="selection-header">
            <h2>SELECT REALITY</h2>
            <p>Choose an existing simulation or initiate a new genesis.</p>
        </header>

        <div class="worlds-grid" id="worlds-grid">
            <!-- New World Card (Always first) -->
            <div class="world-card create-new" onclick="openCreateModal()">
                <div class="card-icon">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <h3>NEW GENESIS</h3>
                <p>Create a new world</p>
            </div>

            <!-- Loading indicator -->
            <div id="loading-indicator" class="loading-card">
                <i class="fa-solid fa-spinner fa-spin"></i>
                <p>Loading worlds...</p>
            </div>
        </div>
    </main>

    <!-- Modal for Creating New World -->
    <div id="create-world-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeCreateModal()">&times;</span>
            <h3>INITIATE GENESIS</h3>
            <div class="input-group">
                <label for="world-name">World Name</label>
                <input type="text" id="world-name" placeholder="Enter reality designation..." autocomplete="off" maxlength="30">
            </div>
            <div class="input-group">
                <label for="world-seed">Seed (Optional)</label>
                <input type="text" id="world-seed" placeholder="Leave empty for random...">
            </div>
            <button class="cta-button modal-btn" onclick="createNewWorld()">
                <span>CONFIRM</span>
            </button>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeDeleteModal()">&times;</span>
            <h3>DELETE WORLD</h3>
            <p style="color: #888; margin-bottom: 20px;">Are you sure you want to delete this world? This action cannot be undone.</p>
            <p style="color: #fff; font-weight: bold; margin-bottom: 25px;" id="delete-world-name"></p>
            <div style="display: flex; gap: 15px;">
                <button class="cta-button modal-btn" style="background: #333;" onclick="closeDeleteModal()">
                    <span>CANCEL</span>
                </button>
                <button class="cta-button modal-btn" style="background: #dc3545;" onclick="confirmDelete()">
                    <span>DELETE</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Reuse the background shader script -->
    <script>
        const canvas = document.getElementById('bg-canvas');
        const gl = canvas.getContext('webgl');

        if (!gl) { console.error("WebGL failed"); }
        
        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            gl.viewport(0, 0, canvas.width, canvas.height);
        }
        window.addEventListener('resize', resize);
        resize();

        const vs = `
            attribute vec2 position;
            void main() {
                gl_Position = vec4(position, 0.0, 1.0);
            }
        `;

        const fs = `
            precision highp float;
            uniform float u_time;
            uniform vec2 u_resolution;
            uniform vec2 u_mouse;

            float random (in vec2 _st) {
                return fract(sin(dot(_st.xy, vec2(12.9898,78.233)))*43758.5453123);
            }

            float noise (in vec2 _st) {
                vec2 i = floor(_st);
                vec2 f = fract(_st);
                float a = random(i);
                float b = random(i + vec2(1.0, 0.0));
                float c = random(i + vec2(0.0, 1.0));
                float d = random(i + vec2(1.0, 1.0));
                vec2 u = f * f * (3.0 - 2.0 * f);
                return mix(a, b, u.x) + (c - a)* u.y * (1.0 - u.x) + (d - b) * u.x * u.y;
            }

            #define NUM_OCTAVES 5

            float fbm ( in vec2 _st) {
                float v = 0.0;
                float a = 0.5;
                vec2 shift = vec2(100.0);
                mat2 rot = mat2(cos(0.5), sin(0.5), -sin(0.5), cos(0.50));
                for (int i = 0; i < NUM_OCTAVES; ++i) {
                    v += a * noise(_st);
                    _st = rot * _st * 2.0 + shift;
                    a *= 0.5;
                }
                return v;
            }

            void main() {
                vec2 st = gl_FragCoord.xy/u_resolution.xy;
                st.x *= u_resolution.x/u_resolution.y;
                vec2 mouse = u_mouse;
                mouse.x *= u_resolution.x/u_resolution.y;
                vec3 color = vec3(0.01, 0.01, 0.02);
                float dist = distance(st, mouse);
                float interaction = smoothstep(0.5, 0.0, dist);
                vec2 warp = (st - mouse) * interaction * 0.5;
                vec2 q = vec2(0.);
                q.x = fbm( st + warp + 0.00*u_time);
                q.y = fbm( st + warp + vec2(1.0));
                vec2 r = vec2(0.);
                r.x = fbm( st + 1.0*q + vec2(1.7,9.2)+ 0.15*u_time );
                r.y = fbm( st + 1.0*q + vec2(8.3,2.8)+ 0.126*u_time);
                float f = fbm(st+r);
                vec3 purple = vec3(0.25, 0.0, 0.55);
                vec3 black = vec3(0.0, 0.0, 0.0);
                float excitement = 1.0 - smoothstep(0.0, 0.6, dist); 
                color = mix(black, purple, f*f*f + 0.05); 
                color += purple * excitement * f * 1.2;
                gl_FragColor = vec4(color, 1.0);
            }
        `;

        const p = gl.createProgram();
        const v = gl.createShader(gl.VERTEX_SHADER);
        const f = gl.createShader(gl.FRAGMENT_SHADER);
        gl.shaderSource(v, vs); gl.compileShader(v);
        gl.shaderSource(f, fs); gl.compileShader(f);
        gl.attachShader(p, v); gl.attachShader(p, f);
        gl.linkProgram(p);
        gl.useProgram(p);

        const pos = gl.getAttribLocation(p, "position");
        const b = gl.createBuffer();
        gl.bindBuffer(gl.ARRAY_BUFFER, b);
        gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1,-1, 1,-1, -1,1, 1,1]), gl.STATIC_DRAW);
        gl.enableVertexAttribArray(pos);
        gl.vertexAttribPointer(pos, 2, gl.FLOAT, false, 0, 0);

        const tLoc = gl.getUniformLocation(p, "u_time");
        const rLoc = gl.getUniformLocation(p, "u_resolution");
        const mLoc = gl.getUniformLocation(p, "u_mouse");

        let mx = 0.5, my = 0.5;
        canvas.addEventListener('mousemove', e => {
            mx = e.clientX / window.innerWidth;
            my = 1.0 - e.clientY / window.innerHeight;
        });

        let targetMx = 0.5, targetMy = 0.5;
        function loop(t) {
            targetMx += (mx - targetMx) * 0.05;
            targetMy += (my - targetMy) * 0.05;
            gl.uniform1f(tLoc, t * 0.001);
            gl.uniform2f(rLoc, canvas.width, canvas.height);
            gl.uniform2f(mLoc, targetMx, targetMy);
            gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);
            requestAnimationFrame(loop);
        }
        loop(0);

        // =====================================================
        // WORLD SELECTION LOGIC
        // =====================================================
        
        const API_URL = 'api/worlds.php';
        let worldToDelete = null;

        // Load worlds on page load
        document.addEventListener('DOMContentLoaded', loadWorlds);

        async function loadWorlds() {
            const grid = document.getElementById('worlds-grid');
            const loadingIndicator = document.getElementById('loading-indicator');
            
            try {
                const response = await fetch(`${API_URL}?action=list`);
                const data = await response.json();
                
                // Remove loading indicator
                if (loadingIndicator) loadingIndicator.remove();
                
                if (data.success && data.worlds) {
                    data.worlds.forEach(world => {
                        const card = createWorldCard(world);
                        grid.appendChild(card);
                    });
                }
            } catch (error) {
                console.error('Failed to load worlds:', error);
                if (loadingIndicator) {
                    loadingIndicator.innerHTML = '<i class="fa-solid fa-exclamation-triangle"></i><p>Failed to load worlds</p>';
                }
            }
        }

        function createWorldCard(world) {
            const card = document.createElement('div');
            card.className = 'world-card';
            card.dataset.id = world.id;
            
            // Generate preview gradient based on seed
            const hue1 = (world.seed * 37) % 360;
            const hue2 = (world.seed * 73) % 360;
            const preview = `linear-gradient(135deg, hsl(${hue1}, 40%, 15%) 0%, hsl(${hue2}, 50%, 20%) 100%)`;
            
            // Format date
            const lastPlayed = world.lastPlayed ? new Date(world.lastPlayed).toLocaleDateString('tr-TR') : 'Never';
            
            card.innerHTML = `
                <div class="world-preview" style="background: ${preview}">
                    <div class="play-overlay"><i class="fa-solid fa-play"></i></div>
                    <div class="world-day-badge">Day ${world.dayCount || 1}</div>
                </div>
                <div class="world-info">
                    <h3>${escapeHtml(world.name)}</h3>
                    <p>Last Played: ${lastPlayed}</p>
                </div>
                <button class="delete-btn" title="Delete World" onclick="event.stopPropagation(); openDeleteModal('${world.id}', '${escapeHtml(world.name)}')">
                    <i class="fa-solid fa-trash"></i>
                </button>
            `;
            
            card.onclick = () => {
                window.location.href = `game.php?world=${world.id}`;
            };
            
            return card;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Create Modal Functions
        function openCreateModal() {
            document.getElementById('create-world-modal').style.display = 'flex';
            document.getElementById('world-name').focus();
        }

        function closeCreateModal() {
            document.getElementById('create-world-modal').style.display = 'none';
            document.getElementById('world-name').value = '';
            document.getElementById('world-seed').value = '';
        }

        async function createNewWorld() {
            const name = document.getElementById('world-name').value.trim();
            const seedInput = document.getElementById('world-seed').value.trim();
            
            if (!name) {
                alert('Please name your reality.');
                return;
            }
            
            const seed = seedInput ? parseFloat(seedInput) || Math.random() * 10000 : Math.random() * 10000;
            
            try {
                const response = await fetch(`${API_URL}?action=save`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        name: name,
                        seed: seed,
                        dayCount: 1,
                        gameTime: 8, // Start at 8 AM
                        createdAt: new Date().toISOString()
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    window.location.href = `game.php?world=${data.id}`;
                } else {
                    alert('Failed to create world: ' + (data.error || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error creating world:', error);
                alert('Failed to create world. Please try again.');
            }
        }

        // Delete Modal Functions
        function openDeleteModal(id, name) {
            worldToDelete = id;
            document.getElementById('delete-world-name').textContent = name;
            document.getElementById('delete-modal').style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').style.display = 'none';
            worldToDelete = null;
        }

        async function confirmDelete() {
            if (!worldToDelete) return;
            
            try {
                const response = await fetch(`${API_URL}?action=delete&id=${worldToDelete}`);
                const data = await response.json();
                
                if (data.success) {
                    // Remove card from grid
                    const card = document.querySelector(`.world-card[data-id="${worldToDelete}"]`);
                    if (card) {
                        card.style.animation = 'fadeOut 0.3s ease-out';
                        setTimeout(() => card.remove(), 300);
                    }
                    closeDeleteModal();
                } else {
                    alert('Failed to delete world: ' + (data.error || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error deleting world:', error);
                alert('Failed to delete world. Please try again.');
            }
        }

        // Close modals when clicking outside
        window.onclick = (e) => {
            if (e.target.classList.contains('modal')) {
                e.target.style.display = 'none';
            }
        };

        // Enter key to submit in create modal
        document.getElementById('world-name').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') createNewWorld();
        });
    </script>

    <style>
        /* Additional styles for world selection */
        .loading-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 200px;
            color: var(--text-secondary);
            gap: 15px;
        }
        
        .loading-card i {
            font-size: 2rem;
            color: var(--accent-purple);
        }
        
        .world-day-badge {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(0, 0, 0, 0.7);
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.75rem;
            color: #00bcd4;
            font-weight: 600;
        }
        
        @keyframes fadeOut {
            from { opacity: 1; transform: scale(1); }
            to { opacity: 0; transform: scale(0.9); }
        }
    </style>
</body>
</html>
