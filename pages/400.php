<?php
// 400 - Bad Request: verwirrtes Monster mit schiefer Lesebrille, Kauderwelsch-Zettel und Papierknäueln.
return [
    'code' => '400',
    'og'   => '400',
    'stylesheets' => ['/assets/error-scenes.css'],
    'css'  => <<<'CSS'
        .status-scene .monster {
            top: 82px;
            left: 28px;
            width: 190px;
            height: 190px;
            animation: confused-tilt 4s ease-in-out infinite;
        }

        .status-scene .shadow {
            bottom: 8px;
            left: 48px;
        }

        .eyes {
            top: 58px;
            gap: 22px;
        }

        .eyebrow {
            position: absolute;
            width: 26px;
            height: 5px;
            background-color: #333;
            border-radius: 3px;
            z-index: 4;
        }

        .eyebrow-left {
            top: -15px;
            left: 44px;
            transform: rotate(-18deg);
        }

        .eyebrow-right {
            top: -7px;
            right: 44px;
            transform: rotate(14deg);
        }

        /* Schiefe Lesebrille */
        .glasses {
            position: absolute;
            top: 53px;
            left: 34px;
            width: 122px;
            height: 48px;
            transform: rotate(9deg);
            z-index: 13;
        }

        .lens {
            position: absolute;
            top: 0;
            width: 48px;
            height: 48px;
            border: 3.5px solid #475569;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.45) 0%, rgba(186, 230, 253, 0.15) 60%, transparent 100%);
            box-sizing: border-box;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.12);
        }

        .lens-left { left: 2px; }
        .lens-right { right: 2px; }

        .glasses-bridge {
            position: absolute;
            top: 18px;
            left: 48px;
            width: 26px;
            height: 10px;
            border-top: 3.5px solid #475569;
            border-radius: 50% 50% 0 0;
        }

        /* Verwirrter kleiner Wellen-/Kringelmund */
        .mouth {
            width: 22px;
            height: 14px;
            border: 4px solid #333;
            border-radius: 55% 45% 45% 55%;
            background-color: transparent;
            bottom: 38px;
            left: 48%;
            transform: translateX(-50%) rotate(-8deg);
        }

        /* Linke Hand kratzt ratlos am Kopf */
        .hand-left {
            top: 6px;
            left: 16px;
            z-index: 14;
            animation: scratch-head 1.8s ease-in-out infinite;
        }

        /* Rechte Hand hält den Kauderwelsch-Zettel */
        .hand-right {
            top: 120px;
            left: 134px;
            right: auto;
            z-index: 15;
        }

        /* Schiefer, Eselsohr-Zettel mit Zeichensalat */
        .garbled-note {
            top: 76px;
            left: 144px;
            width: 96px;
            height: 110px;
            padding: 12px 9px 8px;
            transform: rotate(11deg);
            z-index: 14;
            overflow: hidden;
            animation: note-wobble 4s ease-in-out infinite;
        }

        .garbled-note::before {
            content: '';
            position: absolute;
            top: -2px;
            right: -2px;
            width: 20px;
            height: 20px;
            background: linear-gradient(225deg, #e2e8f0 50%, #dfd3c3 50%);
            border-left: 2px solid #c4b5a5;
            border-bottom: 2px solid #c4b5a5;
            border-radius: 0 0 0 5px;
        }

        .gibberish-badge {
            display: inline-block;
            padding: 1px 6px;
            border-radius: 4px;
            background: #fee2e2;
            border: 1.5px solid #fca5a5;
            color: #b91c1c;
            font-family: 'Courier New', monospace;
            font-size: 11px;
            font-weight: 900;
            transform: rotate(180deg);
            margin-bottom: 5px;
        }

        .gibberish-code {
            display: block;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            font-weight: 900;
            color: #334155;
            letter-spacing: -0.5px;
            transform: rotate(-4deg);
        }

        .error-squiggle {
            display: block;
            height: 6px;
            margin: 5px 2px 7px;
            background:
                linear-gradient(135deg, transparent 35%, #ef4444 37%, #ef4444 55%, transparent 57%) 0 0 / 8px 6px repeat-x,
                linear-gradient(225deg, transparent 35%, #ef4444 37%, #ef4444 55%, transparent 57%) 4px 0 / 8px 6px repeat-x;
        }

        .gibberish-line {
            display: block;
            height: 5px;
            margin: 5px 4px;
            border-radius: 3px;
            background: #cbd5e1;
            transform: rotate(3deg);
        }

        .gibberish-line.short {
            width: 55%;
            transform: rotate(-5deg);
            background: #fca5a5;
        }

        /* Schwebende Frage- & Ausrufezeichen */
        .confuse-mark {
            position: absolute;
            font-weight: 900;
            text-shadow: 2px 2px 0 white;
            z-index: 15;
            animation: question-drift 3s ease-in-out infinite;
        }

        .mark-1 {
            top: 10px;
            left: 88px;
            font-size: 38px;
            color: #f59e0b;
        }

        .mark-2 {
            top: 22px;
            left: 146px;
            font-size: 28px;
            color: #a78bfa;
            animation-delay: -1.1s;
        }

        .mark-3 {
            top: 40px;
            left: 42px;
            font-size: 26px;
            color: #fb7185;
            animation-delay: -2.2s;
        }

        /* Zerknüllte Papierbälle am Boden */
        .paper-ball {
            bottom: 14px;
            width: 30px;
            height: 27px;
            background: #fffdf5;
            border: 2.5px solid #c4b5a5;
            border-radius: 42% 58% 48% 52% / 55% 40% 60% 45%;
            box-shadow: inset -4px -3px 0 #ede5d8, 0 3px 5px rgba(0, 0, 0, 0.1);
            z-index: 12;
        }

        .paper-ball::before {
            content: '';
            position: absolute;
            top: 6px;
            left: 6px;
            width: 12px;
            height: 8px;
            border-top: 2px solid #c4b5a5;
            border-left: 2px solid #c4b5a5;
            border-radius: 3px;
            transform: rotate(25deg);
        }

        .ball-left {
            left: 16px;
            transform: rotate(-15deg);
        }

        .ball-right {
            bottom: 8px;
            left: 214px;
            width: 25px;
            height: 23px;
            transform: rotate(28deg);
        }

        @keyframes confused-tilt {
            0%, 100% { transform: translateY(0) rotate(-3deg); }
            50% { transform: translateY(-10px) rotate(4deg); }
        }

        @keyframes scratch-head {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(5px, -5px) rotate(12deg); }
        }

        @keyframes note-wobble {
            0%, 100% { transform: rotate(11deg); }
            50% { transform: rotate(6deg) translateY(-3px); }
        }
CSS,
    'scene' => <<<'HTML'
            <div class="status-scene" aria-hidden="true">
                <span class="confuse-mark mark-1">?</span>
                <span class="confuse-mark mark-2">¿</span>
                <span class="confuse-mark mark-3">!</span>

                <div class="monster">
                    <div class="eyes">
                        <div class="eyebrow eyebrow-left"></div>
                        <div class="eyebrow eyebrow-right"></div>
                        <div class="eye"><div class="pupil" id="pupil-left"></div></div>
                        <div class="eye"><div class="pupil" id="pupil-right"></div></div>
                    </div>

                    <div class="glasses">
                        <div class="lens lens-left"></div>
                        <div class="glasses-bridge"></div>
                        <div class="lens lens-right"></div>
                    </div>

                    <div class="mouth"></div>

                    <div class="hand hand-left"></div>
                    <div class="hand hand-right"></div>

                    <div class="prop paper garbled-note label">
                        <span class="gibberish-badge">GET</span>
                        <span class="gibberish-code">{?#%&amp;!</span>
                        <span class="error-squiggle"></span>
                        <span class="gibberish-line"></span>
                        <span class="gibberish-line short"></span>
                    </div>
                </div>

                <div class="prop paper-ball ball-left"></div>
                <div class="prop paper-ball ball-right"></div>
                <div class="shadow"></div>
            </div>
HTML,
];
