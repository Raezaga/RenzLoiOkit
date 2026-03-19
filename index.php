<?php
$projects = [
    ["title" => "Review System", "tech" => ["PHP", "PDO", "MySQL"], "desc" => "Secure, high-performance review management system utilizing modern backend architecture.", "node" => "NODE_2193", "file" => "review-system.php"],
    ["title" => "Modern Portfolio", "tech" => ["Tailwind", "JS"], "desc" => "Ultra-responsive visual storytelling system built for speed and seamless interaction.", "node" => "NODE_7369", "file" => "modern-portfolio.php"],
    ["title" => "System Architect", "tech" => ["REST API", "JSON"], "desc" => "Efficient backend logic and data flow optimization for complex system environments.", "node" => "NODE_9600", "file" => "system-architect.php"]
];

$stack = [
    "Frontend" => ["Tailwind CSS", "JavaScript", "Responsive UI"],
    "Backend" => ["PHP (PDO)", "MySQL", "REST APIs"],
    "Infrastructure" => ["Git / GitHub", "Render.com", "CORS Config"]
];
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renz Loi Okit | Full Stack Developer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/scrollreveal"></script>
    <style>
        body { background-color: #020617; cursor: crosshair; margin: 0; padding: 0; }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.1); }
        a, button, input, textarea { cursor: pointer; }
        #particles-js { position: fixed; width: 100%; height: 100%; z-index: -1; }
        
        /* BOOT & LAUNCH OVERLAYS */
        #boot-screen, #launch-screen {
            position: fixed; inset: 0; background: #000; z-index: 9999;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            font-family: monospace; color: #3b82f6; transition: opacity 1.5s ease-in-out;
        }
        #launch-screen { display: none; background: rgba(0, 0, 0, 0.95); backdrop-filter: blur(20px); z-index: 10000; }
        
        .boot-text { font-size: 10px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 8px; opacity: 0; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .animate-fade { animation: fadeIn 0.4s forwards; }

        .loading-bar { width: 200px; height: 1px; background: rgba(59, 130, 246, 0.1); margin-top: 30px; position: relative; overflow: hidden; }
        .loading-progress { position: absolute; width: 100%; height: 100%; background: #3b82f6; left: -100%; }
        .animate-progress { animation: progress 2s ease-in-out forwards; }
        @keyframes progress { to { left: 0; } }

        .scanline { width: 100%; height: 2px; background: rgba(59, 130, 246, 0.05); position: fixed; top: 0; left: 0; z-index: 100; pointer-events: none; animation: scan 8s linear infinite; }
        @keyframes scan { 0% { top: -10%; } 100% { top: 110%; } }
        
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #020617; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
    </style>
</head>
<body class="text-slate-200 overflow-x-hidden selection:bg-blue-500 selection:text-white">

    <div id="boot-screen">
        <div id="boot-log" class="text-left w-64 md:w-96"></div>
        <div id="status-line" class="mt-8 text-[8px] opacity-0 tracking-[5px] uppercase text-white">INITIALIZING_CORE...</div>
    </div>

    <div id="launch-screen">
        <div id="launch-log" class="text-left w-64 md:w-80 space-y-2"></div>
        <div class="loading-bar"><div id="launch-progress" class="loading-progress"></div></div>
    </div>

    <div class="scanline"></div>
    <div id="particles-js"></div>

    <nav class="fixed top-0 w-full z-50 px-6 py-5 flex justify-between items-center bg-[#020617]/80 backdrop-blur-xl border-b border-white/5">
        <div class="text-xl font-black tracking-tighter hover:text-blue-500 transition-colors uppercase">RENZ LOI OKIT<span class="text-blue-500">.</span></div>
        <div class="hidden md:flex gap-10 font-mono text-[11px] tracking-[0.2em]">
            <a href="#projects" class="hover:text-blue-400 transition">/ PROJECTS</a>
            <a href="#specs" class="hover:text-blue-400 transition">/ SPECS</a>
            <a href="#contact" class="hover:text-blue-400 transition">/ CONTACT</a>
        </div>
        <a href="cv.pdf" download class="bg-blue-600 hover:bg-blue-500 px-5 py-2 rounded-full text-[10px] font-bold tracking-widest transition-all shadow-lg shadow-blue-500/20 uppercase">
            DOWNLOAD CV
        </a>
    </nav>

    <section class="min-h-screen flex flex-col justify-center items-center px-6 relative">
        <div class="reveal text-center">
            <span class="font-mono text-blue-500 text-xs tracking-[0.5em] uppercase block mb-4">Full Stack Developer</span>
            <h1 class="text-6xl md:text-9xl font-black leading-tight tracking-tighter italic uppercase">
                CREATING <br> <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 via-indigo-500 to-purple-600">Systems.</span>
            </h1>
        </div>
        <div class="mt-10 reveal-delay flex flex-col md:flex-row gap-6 items-center">
            <p class="text-slate-400 font-mono text-center md:text-left max-w-sm text-xs leading-relaxed border-l border-blue-500/30 pl-4 uppercase">
                Building modern, efficient, and visually appealing systems with 100% responsiveness.
            </p>
            <a href="#projects" class="magnetic bg-white text-black px-10 py-4 rounded-full font-bold hover:scale-105 transition-transform uppercase text-xs">
                EXPLORE WORK
            </a>
        </div>
    </section>

    <section id="projects" class="py-32 px-6">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-[10px] font-mono text-blue-500 tracking-[0.5em] mb-12 uppercase reveal">// Selected Deployments</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach($projects as $project): ?>
                <div class="reveal glass p-10 rounded-[2.5rem] group hover:bg-blue-600/5 transition-all duration-500 border border-white/5 flex flex-col h-full relative overflow-hidden">
                    <div class="absolute top-6 right-8 font-mono text-[8px] text-slate-600 uppercase tracking-widest"><?php echo $project['node']; ?></div>
                    <h3 class="text-3xl font-bold mb-4 group-hover:text-blue-400 transition-colors uppercase leading-tight"><?php echo $project['title']; ?></h3>
                    <p class="text-slate-400 mb-8 text-sm leading-relaxed flex-grow font-medium"><?php echo $project['desc']; ?></p>
                    <div class="flex flex-wrap gap-2 mb-10">
                        <?php foreach($project['tech'] as $t): ?>
                        <span class="text-[9px] font-mono border border-white/10 px-3 py-1 rounded-md uppercase text-slate-500"><?php echo $t; ?></span>
                        <?php endforeach; ?>
                    </div>
                    <button data-file="<?php echo $project['file']; ?>" class="launch-btn w-full py-4 rounded-2xl border border-white/10 group-hover:border-blue-500/50 group-hover:bg-blue-600 font-bold text-[10px] tracking-[0.3em] transition-all uppercase mt-auto">
                        LAUNCH_PROJECT.EXE
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="specs" class="py-32 px-6 border-t border-white/5 bg-[#030712]/50">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-16">
            <div class="reveal">
                <h2 class="text-[10px] font-mono text-blue-500 tracking-[0.5em] mb-12 uppercase">// Academic_Core</h2>
                <div class="glass p-10 rounded-[2.5rem] border border-white/5 relative overflow-hidden group hover:border-blue-500/30 transition-all duration-500 flex flex-col h-full">
                    <div class="absolute top-6 right-8 font-mono text-[8px] text-slate-600 uppercase tracking-widest">EDU_NODE_01</div>
                    <h3 class="text-3xl font-bold mb-4 group-hover:text-blue-400 transition-colors uppercase leading-tight">Information Technology</h3>
                    <p class="text-slate-400 mb-10 text-sm leading-relaxed font-medium">Core system training focused on architecting modern digital infrastructures and secure data management protocols.</p>
                    <div class="flex flex-wrap gap-2 mb-12">
                        <span class="text-[9px] font-mono border border-white/10 px-3 py-1 rounded-md uppercase text-slate-500">System Design</span>
                        <span class="text-[9px] font-mono border border-white/10 px-3 py-1 rounded-md uppercase text-slate-500">Database Security</span>
                    </div>
                    <div class="pt-6 border-t border-white/5 flex justify-between items-center mt-auto">
                        <span class="text-[10px] font-bold tracking-[0.3em] text-blue-500 uppercase">Degree_Verified</span>
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="reveal-delay">
                <h2 class="text-[10px] font-mono text-blue-500 tracking-[0.5em] mb-12 uppercase">// Engine_Specifications</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php foreach($stack as $cat => $items): ?>
                    <div class="glass p-8 rounded-3xl border border-white/5 hover:border-blue-500/30 transition-all duration-500">
                        <p class="text-[10px] font-bold tracking-[0.3em] text-blue-500 mb-6 uppercase"><?php echo $cat; ?>_LOG</p>
                        <div class="flex flex-col gap-3">
                            <?php foreach($items as $item): ?>
                            <span class="text-xs font-medium text-slate-400 uppercase tracking-tight leading-none">> <?php echo $item; ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <div class="bg-blue-600/5 p-8 rounded-3xl border border-blue-500/20 flex flex-col justify-center items-center text-center">
                        <div class="text-[8px] font-mono text-blue-400 animate-pulse tracking-[0.4em] uppercase mb-2">System_Status</div>
                        <div class="text-xl font-black text-blue-500 uppercase italic tracking-tighter">Optimized</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="py-32 px-6 relative">
        <div class="max-w-4xl mx-auto reveal glass p-8 md:p-16 rounded-[3rem] border border-blue-500/10 shadow-2xl shadow-blue-500/5">
            <h2 class="text-4xl font-black mb-2 uppercase italic tracking-tighter leading-none text-white">Connect_System</h2>
            <form action="process.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-10">
                <input type="text" name="name" placeholder="IDENTIFIER" required class="bg-transparent border-b border-white/10 p-4 focus:border-blue-500 outline-none font-mono text-xs transition uppercase tracking-widest text-white">
                <input type="text" name="company" placeholder="ORGANIZATION" required class="bg-transparent border-b border-white/10 p-4 focus:border-blue-500 outline-none font-mono text-xs transition uppercase tracking-widest text-white">
                <textarea name="review" placeholder="INPUT_MESSAGE" required class="md:col-span-2 bg-transparent border-b border-white/10 p-4 h-32 focus:border-blue-500 outline-none font-mono text-xs transition uppercase tracking-widest resize-none text-white"></textarea>
                <button type="submit" class="magnetic md:col-span-2 bg-gradient-to-r from-blue-600 to-indigo-600 py-6 rounded-2xl font-black tracking-[0.4em] hover:shadow-lg hover:shadow-blue-500/40 transition-all text-xs uppercase text-white">
                    TRANSMIT_DATA()
                </button>
            </form>
        </div>
    </section>

    <footer class="py-10 text-center text-slate-700 font-mono text-[9px] tracking-[0.4em] border-t border-white/5 uppercase">
        &copy; 2026 RENZ LOI OKIT // SYSTEM_BUILD_V2.1
    </footer>

    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script>
        // CORE SYSTEM BOOT
        const bootLog = document.getElementById('boot-log');
        const statusLine = document.getElementById('status-line');
        const bootLines = ["> RUNNING_OS: RENZ_SYSTEM_V2.1", "> SECURE_BOOT: ENABLED", "> CHECKING_BACKEND: PHP_PDO... [OK]", "> LOADING_STYLES: TAILWIND_CSS... [OK]", "> CONNECTING_DATABASE: MYSQL... [OK]", "> SYNCING_REST_API_SERVICES... [OK]", "> INITIALIZING_PORTFOLIO_CORE...", "> ACCESS_GRANTED."];
        
        let bIdx = 0;
        function showBoot() {
            if (bIdx < bootLines.length) {
                const p = document.createElement('div');
                p.className = "boot-text animate-fade";
                p.innerText = bootLines[bIdx];
                bootLog.appendChild(p);
                if(bIdx === 3) statusLine.style.opacity = "0.5";
                bIdx++;
                setTimeout(showBoot, 500);
            } else {
                statusLine.innerText = "SYSTEM_READY";
                setTimeout(() => {
                    document.getElementById('boot-screen').style.opacity = '0';
                    setTimeout(() => document.getElementById('boot-screen').style.display = 'none', 1500);
                }, 800);
            }
        }
        window.onload = showBoot;

        // PROJECT LAUNCH SEQUENCE
        function launchProject(projectName, projectFile) {
            const screen = document.getElementById('launch-screen');
            const log = document.getElementById('launch-log');
            const progress = document.getElementById('launch-progress');
            
            screen.style.display = 'flex';
            log.innerHTML = ''; 
            progress.classList.remove('animate-progress');
            void progress.offsetWidth; // Trigger reflow
            progress.classList.add('animate-progress');

            const launchLines = [`> REQUESTING_ACCESS: ${projectName}...`, "> STACK_VALIDATION: OK", "> BYPASSING_FIREWALL...", "> REDIRECTING_TO_STAGING_ENV..."];
            let lIdx = 0;
            function runLaunch() {
                if (lIdx < launchLines.length) {
                    const p = document.createElement('div');
                    p.className = "text-[10px] uppercase tracking-[3px] animate-fade";
                    p.innerText = launchLines[lIdx];
                    log.appendChild(p);
                    lIdx++;
                    setTimeout(runLaunch, 400);
                } else {
                    // Uses the projectFile passed from the button click
                    setTimeout(() => window.location.href = projectFile, 800);
                }
            }
            runLaunch();
        }

        document.querySelectorAll('.launch-btn').forEach(btn => {
            btn.onclick = function() {
                const title = this.closest('.glass').querySelector('h3').innerText;
                const file = this.getAttribute('data-file'); // Retrieves the file path
                launchProject(title, file);
            };
        });

        particlesJS("particles-js", { "particles": { "number": { "value": 60 }, "color": { "value": "#3b82f6" }, "opacity": { "value": 0.3 }, "size": { "value": 1.5 }, "line_linked": { "enable": true, "distance": 150, "color": "#3b82f6", "opacity": 0.1 }, "move": { "enable": true, "speed": 0.8 } } });
        ScrollReveal().reveal('.reveal', { delay: 100, distance: '30px', origin: 'bottom', duration: 1000, easing: 'ease-out' });
        ScrollReveal().reveal('.reveal-delay', { delay: 400, distance: '30px', origin: 'bottom', duration: 1000 });
        
        const magnets = document.querySelectorAll('.magnetic');
        magnets.forEach((m) => {
            m.addEventListener('mousemove', (e) => {
                const pos = m.getBoundingClientRect();
                m.style.transform = `translate(${(e.clientX - pos.left - pos.width/2)*0.2}px, ${(e.clientY - pos.top - pos.height/2)*0.3}px)`;
            });
            m.addEventListener('mouseleave', () => m.style.transform = 'translate(0px, 0px)');
        });
    </script>
</body>
</html>