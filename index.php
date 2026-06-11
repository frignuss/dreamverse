<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dream Verse</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <canvas id="bg-canvas"></canvas>

    <nav>
        <a href="#" class="brand">
            <span>D</span><span>R</span><span>E</span><span>A</span><span>M</span>
            &nbsp;
            <span>V</span><span>E</span><span>R</span><span>S</span><span>E</span>
        </a>
        <div class="nav-links">
            <a href="#">Manifesto</a>
            <a href="#">Engine</a>
            <a href="#">Login</a>
        </div>
    </nav>

    <main class="hero">
        <h1>CREATE<br>YOUR REALITY</h1>
        
        <a href="world_selection.php" class="cta-button">
            <span>ENTER SIMULATION</span>
        </a>

        <div class="ticker">
            <div class="ticker-item"><i class="fa-solid fa-circle-notch"></i> Generative AI</div>
            <div class="ticker-item"><i class="fa-solid fa-cube"></i> Void Sandbox</div>
            <div class="ticker-item"><i class="fa-solid fa-infinity"></i> Infinite Eras</div>
        </div>
    </main>

    <!-- Dark Particles WebGL Shader -->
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

        // Vertex Shader
        const vs = `
            attribute vec2 position;
            void main() {
                gl_Position = vec4(position, 0.0, 1.0);
            }
        `;

        // Fragment Shader - THE VOID EFFECT
        // Deep black background with subtle purple smoke/nebula that follows mouse
        const fs = `
            precision highp float;
            uniform float u_time;
            uniform vec2 u_resolution;
            uniform vec2 u_mouse;

            // Simple noise function
            float random (in vec2 _st) {
                return fract(sin(dot(_st.xy, vec2(12.9898,78.233)))*43758.5453123);
            }

            // Based on Morgan McGuire @morgan3d
            // https://www.shadertoy.com/view/4dS3Wd
            float noise (in vec2 _st) {
                vec2 i = floor(_st);
                vec2 f = fract(_st);

                // Four corners in 2D of a tile
                float a = random(i);
                float b = random(i + vec2(1.0, 0.0));
                float c = random(i + vec2(0.0, 1.0));
                float d = random(i + vec2(1.0, 1.0));

                vec2 u = f * f * (3.0 - 2.0 * f);

                return mix(a, b, u.x) +
                        (c - a)* u.y * (1.0 - u.x) +
                        (d - b) * u.x * u.y;
            }

            #define NUM_OCTAVES 5

            float fbm ( in vec2 _st) {
                float v = 0.0;
                float a = 0.5;
                vec2 shift = vec2(100.0);
                // Rotate to reduce axial bias
                mat2 rot = mat2(cos(0.5), sin(0.5),
                                -sin(0.5), cos(0.50));
                for (int i = 0; i < NUM_OCTAVES; ++i) {
                    v += a * noise(_st);
                    _st = rot * _st * 2.0 + shift;
                    a *= 0.5;
                }
                return v;
            }

            void main() {
                vec2 st = gl_FragCoord.xy/u_resolution.xy;
                // Aspect ratio fix
                st.x *= u_resolution.x/u_resolution.y;

                vec2 mouse = u_mouse;
                mouse.x *= u_resolution.x/u_resolution.y;

                // Dark Void Base
                vec3 color = vec3(0.01, 0.01, 0.02);

                // Mouse interaction distance
                float dist = distance(st, mouse);
                
                // --- HIGHER INTERACTIVITY ---
                // We use the 'dist' to warp the coordinate space 'st'
                // This makes the smoke physically move away/towards mouse
                float interaction = smoothstep(0.5, 0.0, dist); // 1.0 at mouse, 0.0 far away
                
                vec2 warp = (st - mouse) * interaction * 0.5; // Strong push
                
                // Apply warp to the noise inputs
                // Smoke logic
                vec2 q = vec2(0.);
                q.x = fbm( st + warp + 0.00*u_time);
                q.y = fbm( st + warp + vec2(1.0));

                vec2 r = vec2(0.);
                r.x = fbm( st + 1.0*q + vec2(1.7,9.2)+ 0.15*u_time );
                r.y = fbm( st + 1.0*q + vec2(8.3,2.8)+ 0.126*u_time);

                float f = fbm(st+r);

                // Mix colors based on noise
                // DEEP PURPLE MIX
                vec3 purple = vec3(0.25, 0.0, 0.55); // Slightly brighter purple for visibility
                vec3 black = vec3(0.0, 0.0, 0.0);
                
                // Only show color near mouse mainly, or very faintly elsewhere
                // Enhanced excitement calculation
                float excitement = 1.0 - smoothstep(0.0, 0.6, dist); 
                
                // Base faint nebula
                color = mix(black, purple, f*f*f + 0.05); 
                
                // Active glow near mouse
                color += purple * excitement * f * 1.2; // Brighter glow
                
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
            my = 1.0 - e.clientY / window.innerHeight; // WebGL Y flip
        });

        // Easing for smooth follow
        let targetMx = 0.5, targetMy = 0.5;

        function loop(t) {
            targetMx += (mx - targetMx) * 0.05;
            targetMy += (my - targetMy) * 0.05;

            gl.uniform1f(tLoc, t * 0.001);
            gl.uniform2f(rLoc, canvas.width, canvas.height);
            gl.uniform2f(mLoc, targetMx, targetMy); // Pass normalized mouse
            gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);
            requestAnimationFrame(loop);
        }
        loop(0);

    </script>

</body>
</html>
