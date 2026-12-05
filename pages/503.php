<?php
// 503 - Service Unavailable: fleißiges Bau-Monster mit Schutzhelm, Schraubenschlüssel, Absperrbake, Werkzeugkasten und Pylone.
return [
    'code' => '503',
    'og'   => '503',
    'stylesheets' => ['/assets/error-scenes.css'],
    'css'  => <<<'CSS'
        .status-scene .monster {
            top: 76px;
            left: 44px;
            width: 184px;
            height: 184px;
            z-index: 10;
        }

        .status-scene .shadow {
            bottom: 6px;
            left: 62px;
            width: 150px;
        }

        /* --- Gelber Bauhelm mit Stirnlampe ----------------------------------- */

        .hardhat {
            position: absolute;
            width: 126px;
            height: 50px;
            background: linear-gradient(180deg, #fef08a 0%, #facc15 65%, #eab308 100%);
            border: 3px solid #a16207;
            border-radius: 64px 64px 8px 8px;
            top: -28px;
            left: 50%;
            transform: translateX(-50%) rotate(-4deg);
            z-index: 15;
            box-shadow: inset -6px -4px 10px rgba(161, 98, 7, 0.2), 0 4px 8px rgba(0, 0, 0, 0.12);
        }

        /* Mittelrippe oben */
        .hardhat::before {
            content: '';
            position: absolute;
            width: 44px;
            height: 11px;
            background: #eab308;
            border: 2.5px solid #a16207;
            border-bottom: 0;
            border-radius: 8px 8px 0 0;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* Helmschild / Krempe */
        .hardhat::after {
            content: '';
            position: absolute;
            width: 144px;
            height: 11px;
            background: #eab308;
            border: 3px solid #a16207;
            bottom: -7px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 8px;
        }

        .helmet-badge {
            position: absolute;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #fef9c3;
            border: 2.5px solid #a16207;
        }

        .eyes {
            top: 52px;
            gap: 18px;
        }

        .eye {
            width: 36px;
            height: 36px;
        }

        /* Kleiner charmanter Schmieröl-Fleck auf der Wange */
        .grease-smudge {
            position: absolute;
            top: 94px;
            left: 28px;
            width: 18px;
            height: 9px;
            background: rgba(71, 85, 105, 0.32);
            border-radius: 60% 40% 55% 45%;
            transform: rotate(-14deg);
            z-index: 4;
        }

        /* Freundliches, tatkräftiges Lächeln */
        .mouth {
            width: 28px;
            height: 13px;
            border: 3.5px solid #333;
            border-top: 0;
            border-radius: 0 0 40px 40px;
            bottom: 52px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* --- Rechte Hand schwingt großen Schraubenschlüssel ------------------ */

        .wrench-arm {
            position: absolute;
            top: 86px;
            right: -20px;
            width: 32px;
            height: 32px;
            transform-origin: center center;
            animation: wrench-turn 2.4s ease-in-out infinite;
            z-index: 16;
        }

        .wrench-arm .hand-right {
            top: 0;
            right: 0;
        }

        .wrench {
            position: absolute;
            top: -54px;
            left: 4px;
            width: 30px;
            height: 68px;
            transform: rotate(18deg);
            z-index: 15;
        }

        .wrench-shaft {
            position: absolute;
            top: 20px;
            left: 9px;
            width: 11px;
            height: 46px;
            background: linear-gradient(90deg, #e2e8f0, #94a3b8);
            border: 2.5px solid #475569;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .wrench-jaw {
            position: absolute;
            top: 0;
            left: 1px;
            width: 27px;
            height: 25px;
            background: linear-gradient(135deg, #f1f5f9, #94a3b8);
            border: 2.5px solid #475569;
            border-radius: 50%;
            box-sizing: border-box;
            clip-path: polygon(0% 0%, 34% 0%, 34% 48%, 66% 48%, 66% 0%, 100% 0%, 100% 100%, 0% 100%);
        }

        /* Linke Hand stützt sich auf die Baustellen-Absperrung */
        .hand-left {
            top: 126px;
            left: -8px;
            z-index: 16;
        }

        /* --- Vordergrund: Baustellen-Absperrbake mit Blinkleuchte ------------ */

        .status-scene .barrier {
            bottom: 14px;
            left: 62px;
            width: 148px;
            height: 64px;
            z-index: 14;
        }

        .barrier-board {
            position: absolute;
            top: 12px;
            left: 0;
            width: 100%;
            height: 26px;
            background: repeating-linear-gradient(
                135deg,
                #facc15 0 14px,
                #1e293b 14px 28px
            );
            border: 3px solid #334155;
            border-radius: 6px;
            box-sizing: border-box;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.18);
        }

        .barrier-leg {
            position: absolute;
            top: 34px;
            width: 9px;
            height: 30px;
            background: #94a3b8;
            border: 2.5px solid #475569;
            border-radius: 4px;
            box-sizing: border-box;
            z-index: -1;
        }

        .leg-l { left: 18px; transform: rotate(8deg); }
        .leg-r { right: 18px; transform: rotate(-8deg); }

        /* Gelbe Baustellen-Warnlampe auf der Bake */
        .beacon {
            position: absolute;
            top: -10px;
            left: 14px;
            width: 18px;
            height: 22px;
            background: radial-gradient(circle at 45% 45%, #fef9c3, #f59e0b);
            border: 2.5px solid #92400e;
            border-radius: 9px 9px 3px 3px;
            box-sizing: border-box;
            animation: beacon-flash 1.2s ease-in-out infinite alternate;
        }

        /* --- Links am Boden: Roter Werkzeugkasten ---------------------------- */

        .status-scene .toolbox {
            bottom: 14px;
            left: 4px;
            width: 62px;
            height: 40px;
            background: linear-gradient(180deg, #ef4444 0%, #dc2626 100%);
            border: 3px solid #991b1b;
            border-radius: 6px;
            z-index: 15;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.18);
        }

        .toolbox::before {
            content: '';
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 22px;
            height: 8px;
            border: 3px solid #475569;
            border-bottom: 0;
            border-radius: 6px 6px 0 0;
        }

        .toolbox::after {
            content: '';
            position: absolute;
            top: 12px;
            left: 0;
            right: 0;
            height: 3px;
            background: #991b1b;
        }

        .toolbox-latch {
            position: absolute;
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
            width: 12px;
            height: 11px;
            background: #fde047;
            border: 2px solid #854d0e;
            border-radius: 2px;
            z-index: 2;
        }

        /* --- Rechts am Boden: Große Leitpylone ------------------------------- */

        .status-scene .cone-wrapper {
            bottom: 14px;
            right: 6px;
            width: 52px;
            height: 64px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            z-index: 15;
        }

        .cone-body {
            width: 38px;
            height: 54px;
            background: linear-gradient(
                to bottom,
                #fb923c 0%, #f97316 24%,
                #ffffff 24%, #f1f5f9 44%,
                #f97316 44%, #ea580c 66%,
                #ffffff 66%, #f1f5f9 82%,
                #ea580c 82%, #c2410c 100%
            );
            clip-path: polygon(32% 0%, 68% 0%, 100% 100%, 0% 100%);
            filter: drop-shadow(0 2px 3px rgba(0, 0, 0, 0.18));
        }

        .cone-base {
            width: 50px;
            height: 9px;
            background: #c2410c;
            border: 2px solid #7c2d12;
            border-radius: 4px;
            margin-top: -2px;
            box-sizing: border-box;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
        }

        @keyframes wrench-turn {
            0%, 100% { transform: rotate(-14deg); }
            50% { transform: rotate(22deg); }
        }

        @keyframes beacon-flash {
            0% { box-shadow: 0 0 4px rgba(245, 158, 11, 0.3); filter: brightness(0.95); }
            100% { box-shadow: 0 0 16px 5px rgba(251, 191, 36, 0.75); filter: brightness(1.15); }
        }
CSS,
    'scene' => <<<'HTML'
            <div class="status-scene" aria-hidden="true">
                <div class="monster">
                    <div class="hardhat">
                        <div class="helmet-badge"></div>
                    </div>

                    <div class="eyes">
                        <div class="eye"><div class="pupil" id="pupil-left"></div></div>
                        <div class="eye"><div class="pupil" id="pupil-right"></div></div>
                    </div>

                    <div class="grease-smudge"></div>
                    <div class="mouth"></div>

                    <div class="hand hand-left"></div>

                    <div class="wrench-arm">
                        <div class="wrench">
                            <div class="wrench-jaw"></div>
                            <div class="wrench-shaft"></div>
                        </div>
                        <div class="hand hand-right"></div>
                    </div>
                </div>

                <div class="prop toolbox">
                    <div class="toolbox-latch"></div>
                </div>

                <div class="prop barrier">
                    <div class="beacon"></div>
                    <div class="barrier-board"></div>
                    <div class="barrier-leg leg-l"></div>
                    <div class="barrier-leg leg-r"></div>
                </div>

                <div class="prop cone-wrapper">
                    <div class="cone-body"></div>
                    <div class="cone-base"></div>
                </div>

                <div class="shadow"></div>
            </div>
HTML,
];
