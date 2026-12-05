<?php
// 418 - I'm a Teapot: gemütliches Teekannen-Monster mit Kännchen-Hütchen, dampfender Teekanne, Teetasse und Keks.
return [
    'code' => '418',
    'og'   => '418',
    'stylesheets' => ['/assets/error-scenes.css'],
    'css'  => <<<'CSS'
        .status-scene .monster {
            top: 84px;
            left: 44px;
            width: 192px;
            height: 192px;
            z-index: 10;
        }

        .status-scene .shadow {
            bottom: 8px;
            left: 65px;
        }

        /* Passendes Porzellan-Deckel-Hütchen auf dem Kopf ("I'm a Teapot!") */
        .teapot-hat {
            position: absolute;
            top: -18px;
            left: 50%;
            transform: translateX(-50%) rotate(-4deg);
            width: 92px;
            height: 28px;
            background: linear-gradient(180deg, #81d4fa 0%, #4fc3f7 100%);
            border: 3px solid #0288d1;
            border-radius: 50px 50px 10px 10px;
            z-index: 15;
            box-shadow: inset 0 4px 6px rgba(255, 255, 255, 0.55), 0 4px 8px rgba(2, 136, 209, 0.2);
        }

        .teapot-hat::before {
            content: '';
            position: absolute;
            top: -14px;
            left: 50%;
            transform: translateX(-50%);
            width: 16px;
            height: 16px;
            background: radial-gradient(circle at 35% 35%, #e1f5fe, #0288d1);
            border: 2.5px solid #01579b;
            border-radius: 50%;
        }

        .teapot-hat::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: -8px;
            right: -8px;
            height: 8px;
            background: #e1f5fe;
            border: 2.5px solid #0288d1;
            border-radius: 10px;
        }

        .eyes {
            top: 56px;
            gap: 20px;
        }

        /* Rosige Wohlfühl-Bäckchen */
        .blush {
            position: absolute;
            top: 98px;
            width: 24px;
            height: 13px;
            background: rgba(244, 63, 94, 0.28);
            border-radius: 50%;
            filter: blur(1px);
            z-index: 3;
        }

        .blush-left { left: 26px; }
        .blush-right { right: 26px; }

        /* Fröhliches Lächeln */
        .mouth {
            width: 32px;
            height: 16px;
            border: 4px solid #333;
            border-top: 0;
            border-radius: 0 0 50px 50px;
            bottom: 42px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* --- Linke Seite: Teetasse mit Untertasse, Teebeutel-Fähnchen & Keks --- */

        .hand-left {
            top: 118px;
            left: -14px;
            z-index: 16;
        }

        .teacup-set {
            position: absolute;
            top: -26px;
            left: -34px;
            width: 66px;
            height: 46px;
            z-index: 15;
        }

        .teacup-body {
            position: absolute;
            bottom: 8px;
            left: 12px;
            width: 38px;
            height: 28px;
            background: linear-gradient(180deg, #ffffff 0%, #e1f5fe 100%);
            border: 2.5px solid #0288d1;
            border-radius: 4px 4px 18px 18px;
            box-shadow: inset -4px -3px 6px rgba(2, 136, 209, 0.12);
        }

        /* Henkel der Tasse */
        .teacup-body::after {
            content: '';
            position: absolute;
            top: 4px;
            left: -10px;
            width: 9px;
            height: 13px;
            border: 2.5px solid #0288d1;
            border-right: 0;
            border-radius: 10px 0 0 10px;
        }

        /* Dangling Teebeutel-Schnur + gelbes Fähnchen */
        .teabag-tag {
            position: absolute;
            top: 11px;
            right: 4px;
            width: 11px;
            height: 13px;
            background: #fcd34d;
            border: 1.5px solid #b45309;
            border-radius: 2px;
            transform: rotate(10deg);
            z-index: 3;
        }

        .teabag-tag::before {
            content: '';
            position: absolute;
            top: -11px;
            left: 4px;
            width: 1.5px;
            height: 11px;
            background: #78350f;
            transform: rotate(-20deg);
        }

        .saucer {
            position: absolute;
            bottom: 3px;
            left: 2px;
            width: 58px;
            height: 9px;
            background: #b3e5fc;
            border: 2.5px solid #0288d1;
            border-radius: 50%;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.14);
        }

        /* Kleiner Schoko-Keks auf der Untertasse */
        .biscuit {
            position: absolute;
            bottom: 8px;
            right: 3px;
            width: 18px;
            height: 12px;
            background:
                radial-gradient(circle at 35% 45%, #78350f 0 1.6px, transparent 2px),
                radial-gradient(circle at 70% 60%, #78350f 0 1.6px, transparent 2px),
                #eab308;
            border: 2px solid #a16207;
            border-radius: 50%;
            transform: rotate(18deg);
            z-index: 4;
        }

        /* --- Rechte Seite: Die beliebte hellblaue Teekanne mit Herz & Dampf --- */

        .hand-right {
            top: 110px;
            right: -18px;
            z-index: 16;
            animation: pour-tilt 4s ease-in-out infinite;
        }

        .teapot {
            position: absolute;
            width: 54px;
            height: 42px;
            background: linear-gradient(145deg, #b3e5fc 0%, #81d4fa 55%, #4fc3f7 100%);
            border: 2.5px solid #0288d1;
            border-radius: 22px 22px 13px 13px;
            top: -34px;
            left: -10px;
            z-index: 15;
            box-sizing: border-box;
            box-shadow: inset -5px -5px 10px rgba(2, 136, 209, 0.18), 0 4px 8px rgba(0, 0, 0, 0.18);
        }

        /* Tülle */
        .teapot::before {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            border: 5px solid #4fc3f7;
            border-top: transparent;
            border-right: transparent;
            border-radius: 0 0 0 16px;
            top: 6px;
            left: -15px;
            transform: rotate(18deg);
            filter: drop-shadow(-1px 1px 0 #0288d1);
        }

        /* Henkel */
        .teapot::after {
            content: '';
            position: absolute;
            width: 14px;
            height: 20px;
            border: 4.5px solid #4fc3f7;
            border-left: transparent;
            border-radius: 0 14px 14px 0;
            top: 6px;
            right: -16px;
            filter: drop-shadow(1px 1px 0 #0288d1);
        }

        /* Kleines Herzchen-Dekor auf der Kanne */
        .teapot-heart {
            position: absolute;
            top: 12px;
            left: 50%;
            transform: translateX(-50%);
            color: #ffffff;
            font-size: 13px;
            line-height: 1;
            text-shadow: 0 1px 2px rgba(2, 136, 209, 0.45);
        }

        .teapot-lid {
            position: absolute;
            width: 30px;
            height: 10px;
            background-color: #4fc3f7;
            border: 2px solid #0288d1;
            border-bottom: 0;
            border-radius: 15px 15px 0 0;
            top: -11px;
            left: 50%;
            transform: translateX(-50%);
        }

        .teapot-lid::before {
            content: '';
            position: absolute;
            width: 8px;
            height: 8px;
            background-color: #0288d1;
            border-radius: 50%;
            top: -7px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* Duftende Dampfwölkchen & Herz-Dampf */
        .steam {
            position: absolute;
            width: 11px;
            height: 11px;
            background-color: rgba(255, 255, 255, 0.88);
            border-radius: 50%;
            top: -4px;
            left: -18px;
            filter: blur(1.5px);
            opacity: 0;
            animation: steam-rise 2.4s infinite ease-out;
        }

        .steam-2 {
            left: -12px;
            width: 9px;
            height: 9px;
            animation-delay: 0.8s;
        }

        .steam-cup {
            top: -12px;
            left: 24px;
            width: 9px;
            height: 9px;
            animation-delay: 0.4s;
        }

        .steam-heart {
            position: absolute;
            top: -12px;
            left: -16px;
            color: #f472b6;
            font-size: 15px;
            opacity: 0;
            text-shadow: 0 0 4px white;
            animation: heart-steam 3.2s infinite ease-out;
            animation-delay: 1.2s;
        }

        @keyframes pour-tilt {
            0%, 100% { transform: rotate(0deg) translateY(0); }
            50% { transform: rotate(-12deg) translateY(-4px); }
        }

        @keyframes steam-rise {
            0% { transform: translateY(0) scale(0.8); opacity: 0.85; }
            100% { transform: translateY(-34px) scale(2.3); opacity: 0; }
        }

        @keyframes heart-steam {
            0% { transform: translateY(0) scale(0.6) rotate(-10deg); opacity: 0; }
            25% { opacity: 0.95; }
            100% { transform: translateY(-44px) scale(1.25) rotate(12deg); opacity: 0; }
        }
CSS,
    'scene' => <<<'HTML'
            <div class="status-scene" aria-hidden="true">
                <div class="monster">
                    <div class="teapot-hat"></div>

                    <div class="eyes">
                        <div class="eye"><div class="pupil" id="pupil-left"></div></div>
                        <div class="eye"><div class="pupil" id="pupil-right"></div></div>
                    </div>

                    <div class="blush blush-left"></div>
                    <div class="blush blush-right"></div>
                    <div class="mouth"></div>

                    <div class="hand hand-left">
                        <div class="teacup-set">
                            <div class="steam steam-cup"></div>
                            <div class="teacup-body">
                                <div class="teabag-tag"></div>
                            </div>
                            <div class="biscuit"></div>
                            <div class="saucer"></div>
                        </div>
                    </div>

                    <div class="hand hand-right">
                        <div class="teapot">
                            <div class="teapot-lid"></div>
                            <span class="teapot-heart">♥</span>
                            <div class="steam"></div>
                            <div class="steam steam-2"></div>
                            <span class="steam-heart">♥</span>
                        </div>
                    </div>
                </div>

                <div class="shadow"></div>
            </div>
HTML,
];
