<?php
// 404 - Not Found: Detektiv-Monster mit Karomütze, schwenkender Lupe, Fußspuren und leerem Seitenumriss.
return [
    'code' => '404',
    'og'   => '404',
    'stylesheets' => ['/assets/error-scenes.css'],
    'css'  => <<<'CSS'
        .status-scene .monster {
            top: 76px;
            left: 28px;
            width: 186px;
            height: 186px;
            z-index: 10;
        }

        .status-scene .shadow {
            bottom: 12px;
            left: 46px;
            width: 148px;
        }

        /* Karomütze im Sherlock-Stil */
        .detective-hat {
            position: absolute;
            top: -28px;
            left: 26px;
            width: 132px;
            height: 50px;
            background:
                repeating-linear-gradient(90deg, rgba(120, 53, 15, 0.14) 0 10px, transparent 10px 20px),
                repeating-linear-gradient(0deg, rgba(120, 53, 15, 0.14) 0 10px, transparent 10px 20px),
                linear-gradient(180deg, #d6a87c 0%, #b88658 100%);
            border: 3px solid #78350f;
            border-radius: 65px 65px 10px 10px;
            transform: rotate(-4deg);
            z-index: 15;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.14);
        }

        /* Vorder- und Hinterschirm der Detektivmütze */
        .detective-hat::before,
        .detective-hat::after {
            content: '';
            position: absolute;
            bottom: -4px;
            width: 44px;
            height: 13px;
            background: #925c31;
            border: 3px solid #78350f;
            border-radius: 20px;
            z-index: -1;
        }

        .detective-hat::before { left: -24px; transform: rotate(10deg); }
        .detective-hat::after { right: -24px; transform: rotate(-10deg); }

        .hat-bow {
            position: absolute;
            top: -9px;
            left: 50%;
            transform: translateX(-50%);
            width: 22px;
            height: 9px;
            border: 3px solid #78350f;
            border-radius: 10px;
            background: #fde68a;
        }

        .eyes {
            top: 52px;
            gap: 20px;
        }

        .eye {
            width: 38px;
            height: 38px;
        }

        /* Besorgt-fragende Augenbrauen */
        .eyebrow {
            position: absolute;
            width: 24px;
            height: 4.5px;
            background: #333;
            border-radius: 3px;
            top: -11px;
            z-index: 4;
        }

        .eyebrow-left { left: 42px; transform: rotate(-16deg); }
        .eyebrow-right { right: 42px; transform: rotate(16deg); }

        .mouth {
            width: 30px;
            height: 14px;
            border: 4px solid #333;
            border-bottom: 0;
            border-radius: 50px 50px 0 0;
            bottom: 36px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* Linke Hand hält kleine Schatz-/Suchkarte */
        .hand-left {
            top: 124px;
            left: -8px;
            z-index: 15;
        }

        .status-scene .clue-map {
            top: 82px;
            left: -34px;
            width: 56px;
            height: 64px;
            background: #fef3c7;
            border: 3px solid #d97706;
            border-radius: 6px;
            transform: rotate(-16deg);
            z-index: 13;
            padding: 8px 6px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
        }

        .map-trail {
            display: block;
            border-bottom: 2.5px dashed #b45309;
            margin: 8px 2px 4px;
            transform: rotate(-18deg);
        }

        .map-x {
            display: block;
            text-align: right;
            color: #dc2626;
            font-size: 15px;
            font-weight: 900;
            line-height: 1;
        }

        /* Rechte Hand schwenkt große Detektiv-Lupe */
        .search-arm {
            position: absolute;
            top: 102px;
            right: -24px;
            width: 34px;
            height: 34px;
            transform-origin: center center;
            animation: lens-sweep 4.2s ease-in-out infinite;
            z-index: 16;
        }

        .search-arm .hand-right {
            top: 0;
            right: 0;
        }

        .magnifying-glass {
            position: absolute;
            width: 66px;
            height: 66px;
            border: 6px solid #475569;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, rgba(255, 255, 255, 0.65) 0%, rgba(186, 230, 253, 0.35) 65%, rgba(125, 211, 252, 0.2) 100%);
            top: -82px;
            left: -22px;
            box-sizing: border-box;
            box-shadow: inset 0 0 0 3px #fbbf24, 0 5px 12px rgba(15, 23, 42, 0.22);
        }

        /* Lichtreflex auf dem Lupenglas */
        .magnifying-glass::before {
            content: '';
            position: absolute;
            top: 9px;
            left: 10px;
            width: 18px;
            height: 8px;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 50%;
            transform: rotate(-35deg);
        }

        /* Holzgriff */
        .magnifying-glass::after {
            content: '';
            position: absolute;
            width: 10px;
            height: 44px;
            background: linear-gradient(90deg, #8d6e63, #5d4037);
            border-radius: 5px;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-top: 2px;
        }

        /* Gestrichelter leerer Umriss der verschwundenen Seite am Boden */
        .missing-page {
            bottom: 8px;
            right: 6px;
            width: 82px;
            height: 54px;
            border: 3px dashed #94a3b8;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.32);
            transform: rotate(7deg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 22px;
            font-weight: 900;
            z-index: 12;
        }

        /* Verblassende Fußspuren */
        .footprint {
            position: absolute;
            width: 16px;
            height: 10px;
            background: rgba(100, 116, 139, 0.45);
            border-radius: 60% 40% 40% 60% / 55% 55% 45% 45%;
            z-index: 5;
            animation: step-fade 3.6s ease-in-out infinite;
        }

        .footprint::after {
            content: '';
            position: absolute;
            right: -6px;
            top: 1px;
            width: 5px;
            height: 8px;
            background: inherit;
            border-radius: 50%;
        }

        .fp-1 { bottom: 26px; left: 26px; transform: rotate(-10deg); animation-delay: 0s; }
        .fp-2 { bottom: 14px; left: 76px; transform: rotate(8deg); animation-delay: 0.9s; }
        .fp-3 { bottom: 24px; left: 132px; transform: rotate(-6deg); animation-delay: 1.8s; }

        .question {
            top: 10px;
            right: 26px;
        }

        @keyframes lens-sweep {
            0%, 100% { transform: rotate(-6deg) translateY(0); }
            50% { transform: rotate(24deg) translateY(6px); }
        }

        @keyframes step-fade {
            0%, 100% { opacity: 0.15; }
            50% { opacity: 0.75; }
        }
CSS,
    'scene' => <<<'HTML'
            <div class="status-scene" aria-hidden="true">
                <div class="question">?</div>

                <div class="monster">
                    <div class="detective-hat">
                        <div class="hat-bow"></div>
                    </div>

                    <div class="eyes">
                        <div class="eyebrow eyebrow-left"></div>
                        <div class="eyebrow eyebrow-right"></div>
                        <div class="eye"><div class="pupil" id="pupil-left"></div></div>
                        <div class="eye"><div class="pupil" id="pupil-right"></div></div>
                    </div>

                    <div class="mouth"></div>

                    <div class="prop clue-map">
                        <span class="map-trail"></span>
                        <span class="map-x">×</span>
                    </div>
                    <div class="hand hand-left"></div>

                    <div class="search-arm">
                        <div class="magnifying-glass"></div>
                        <div class="hand hand-right"></div>
                    </div>
                </div>

                <div class="footprint fp-1"></div>
                <div class="footprint fp-2"></div>
                <div class="footprint fp-3"></div>
                <div class="prop missing-page">?</div>
                <div class="shadow"></div>
            </div>
HTML,
];
