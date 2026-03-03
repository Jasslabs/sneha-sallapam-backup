<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Card Distribution</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: black;
            overflow: hidden;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
        .bg-layer {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1e1b4b, #581c87, #831843);
            opacity: 0.8;
        }
        .container-main {
            position: relative;
            z-index: 10;
            padding: 20px;
        }
        .title {
            font-size: 4rem;
            font-weight: bold;
            color: #f472b6;
            text-align: center;
            margin: 20px 0;
        }
        .phase-box {
            text-align: center;
            margin: 20px 0;
        }
        .phase-label {
            background: linear-gradient(135deg, #a855f7, #ec4899);
            color: white;
            padding: 15px 40px;
            border-radius: 30px;
            display: inline-block;
            font-size: 1.5rem;
            font-weight: bold;
        }
        .stage {
            height: 600px;
            position: relative;
            perspective: 2000px;
        }
        .card-item {
            position: absolute;
            width: 160px;
            height: 240px;
            left: 50%;
            top: 50%;
            transition: all 0.7s ease-out;
        }
        .card-inner {
            width: 100%;
            height: 100%;
            border-radius: 15px;
            border: 3px solid white;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
        }
        .card-top {
            height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            background: rgba(255,255,255,0.2);
        }
        .card-bottom {
            padding: 10px;
            text-align: center;
            color: white;
        }
        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .g1 { background: linear-gradient(135deg, #9333ea, #ec4899); }
        .g2 { background: linear-gradient(135deg, #2563eb, #22d3ee); }
        .g3 { background: linear-gradient(135deg, #059669, #34d399); }
        .g4 { background: linear-gradient(135deg, #ea580c, #ef4444); }
        .g5 { background: linear-gradient(135deg, #db2777, #fb7185); }
        .g6 { background: linear-gradient(135deg, #0d9488, #22d3ee); }
        .g7 { background: linear-gradient(135deg, #4f46e5, #a78bfa); }
        .g8 { background: linear-gradient(135deg, #d97706, #fbbf24); }
        .g9 { background: linear-gradient(135deg, #dc2626, #ec4899); }
        .g10 { background: linear-gradient(135deg, #059669, #22c55e); }
    </style>
</head>
<body>
    <div class="bg-layer"></div>
    <div class="container-main">
        <h1 class="title">Card Workshop</h1>
        <div class="phase-box">
            <div class="phase-label" id="phaseText">Introduction</div>
        </div>
        <div class="stage" id="stage"></div>
    </div>

    <script>
        var cardsData = [
            { id: 1, cls: 'g1', name: 'Community', emoji: '👥' },
            { id: 2, cls: 'g2', name: 'Peace', emoji: '🕊️' },
            { id: 3, cls: 'g3', name: 'Care', emoji: '🤲' },
            { id: 4, cls: 'g4', name: 'Learning', emoji: '📚' },
            { id: 5, cls: 'g5', name: 'Harmony', emoji: '☮️' },
            { id: 6, cls: 'g6', name: 'Faith', emoji: '✨' },
            { id: 7, cls: 'g7', name: 'Love', emoji: '💝' },
            { id: 8, cls: 'g8', name: 'Hope', emoji: '🌟' },
            { id: 9, cls: 'g9', name: 'Support', emoji: '🤝' },
            { id: 10, cls: 'g10', name: 'Joy', emoji: '😊' }
        ];

        var phaseNames = ['Introduction', 'Spiral', 'Shuffle', 'Wave', 'Cascade', 'Fan', 'Matrix', 'Finale'];
        var currentPhase = 0;
        var step = 0;
        var elements = [];

        function init() {
            var stage = document.getElementById('stage');
            for (var i = 0; i < cardsData.length; i++) {
                var data = cardsData[i];
                var div = document.createElement('div');
                div.className = 'card-item';
                div.innerHTML = '<div class="card-inner ' + data.cls + '"><div class="card-top">' + data.emoji + '</div><div class="card-bottom"><div class="card-title">' + data.name + '</div><div>Card ' + data.id + '</div></div></div>';
                stage.appendChild(div);
                elements.push(div);
            }
        }

        function getPos(idx, phase, s) {
            var total = cardsData.length;
            var x = 0;
            var y = 0;
            var r = 0;
            var sc = 1;
            var op = 1;
            var z = 0;

            if (phase === 0) {
                sc = 0.1 + Math.min(s / 10, 1) * 0.9;
                op = Math.min(s / 15, 1);
                z = -idx * 5;
            } else if (phase === 1) {
                var a = (idx / total) * Math.PI * 4 + s * 0.1;
                var rad = 200 + Math.sin(s * 0.1) * 50;
                x = Math.cos(a) * rad;
                y = Math.sin(a) * rad;
                r = a * 57.3;
                z = Math.sin(a) * 50;
            } else if (phase === 2) {
                x = Math.sin(s * 0.3 + idx) * 150;
                y = Math.cos(s * 0.2 + idx * 0.5) * 100;
                r = Math.sin(s * 0.2 + idx) * 45;
            } else if (phase === 3) {
                x = (idx - total / 2) * 80;
                y = Math.sin(s * 0.15 + idx * 0.5) * 120;
            } else if (phase === 4) {
                var d = idx * 3;
                var p = Math.max(0, Math.min(1, (s - d) / 20));
                x = ((idx % 5) * 180 - 360) * p;
                y = (Math.floor(idx / 5) * 240 - 120) * p - (1 - p) * 300;
                r = (1 - p) * 720;
                op = 0.3 + p * 0.7;
            } else if (phase === 5) {
                var ang = ((idx - total / 2) / total) * 180;
                x = Math.sin(ang * 0.0174) * 280;
                y = -Math.cos(ang * 0.0174) * 168 + 50;
                r = ang;
            } else if (phase === 6) {
                x = ((idx % 5) - 2) * 180;
                y = (Math.floor(idx / 5) - 0.5) * 240;
            } else if (phase === 7) {
                var pr = Math.min(s / 40, 1);
                var an = (idx / total) * 6.28;
                x = Math.cos(an) * pr * 400;
                y = Math.sin(an) * pr * 400;
                r = pr * 720;
                op = 1 - pr * 0.5;
            }

            return { x: x, y: y, r: r, sc: sc, op: op, z: z };
        }

        function update() {
            for (var i = 0; i < elements.length; i++) {
                var pos = getPos(i, currentPhase, step);
                var el = elements[i];
                el.style.transform = 'translate(-50%, -50%) translate3d(' + pos.x + 'px, ' + pos.y + 'px, ' + pos.z + 'px) rotateZ(' + pos.r + 'deg) scale(' + pos.sc + ')';
                el.style.opacity = pos.op;
                el.style.zIndex = Math.round(pos.z + 100);
            }
        }

        function animate() {
            update();
            step = step + 1;
            requestAnimationFrame(animate);
        }

        function changePhase() {
            var durations = [20, 30, 25, 30, 25, 30, 30, 40];
            if (step >= durations[currentPhase]) {
                currentPhase = (currentPhase + 1) % 8;
                step = 0;
                document.getElementById('phaseText').textContent = phaseNames[currentPhase];
            }
        }

        init();
        animate();
        setInterval(changePhase, 100);
    </script>
</body>
</html>