<?php
// 401 - Unauthorized: Nachtwächter-Monster mit leuchtender Laterne und goldenem Schlüssel vor verschlossener Login-Tür.
return [
    'code' => '401',
    'og'   => '401',
    'stylesheets' => ['/assets/error-scenes.css'],
    'css'  => <<<'CSS'
        /* Verschlossene Bogen-Tür im Hintergrund links */
        .status-scene .login-door {
            left: 6px;
            top: 42px;
            width: 116px;
            height: 242px;
            background: linear-gradient(180deg, #475569 0%, #334155 100%);
            border: 5px solid #1e293b;
            border-radius: 58px 58px 6px 6px;
            z-index: 4;
            box-shadow: inset 0 6px 12px rgba(255, 255, 255, 0.1), 0 8px 18px rgba(15, 23, 42, 0.2);
        }

        .login-door::before {
            content: '';
            position: absolute;
            inset: 10px;
            border: 2px solid rgba(148, 163, 184, 0.35);
            border-radius: 48px 48px 3px 3px;
        }

        .door-hinge {
            position: absolute;
            left: -4px;
            width: 14px;
            height: 8px;
            background: #fbbf24;
            border: 2px solid #b45309;
            border-radius: 3px;
        }

        .hinge-top { top: 78px; }
        .hinge-bottom { bottom: 38px; }

        .door-badge {
            position: absolute;
            top: 26px;
            left: 50%;
            transform: translateX(-50%);
            padding: 2px 9px;
            border-radius: 10px;
            background: #fef3c7;
            border: 2px solid #f59e0b;
            color: #92400e;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.5px;
        }

        /* Unbekannter Gast (? Silhouette) an der Tür */
        .guest-slot {
            position: absolute;
            top: 62px;
            left: 50%;
            transform: translateX(-50%);
            width: 52px;
            height: 58px;
            background: #1e293b;
            border: 2.5px solid #64748b;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #93c5fd;
            font-size: 26px;
            font-weight: 900;
            box-shadow: inset 0 3px 6px rgba(0, 0, 0, 0.45);
        }

        /* Goldenes Schlüsselloch-Schild */
        .keyhole-plate {
            position: absolute;
            top: 138px;
            left: 24px;
            width: 28px;
            height: 44px;
            background: linear-gradient(180deg, #fde68a 0%, #f59e0b 100%);
            border: 2px solid #b45309;
            border-radius: 14px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }

        .keyhole-plate::before {
            content: '';
            position: absolute;
            top: 9px;
            left: 50%;
            transform: translateX(-50%);
            width: 10px;
            height: 10px;
            background: #1e293b;
            border-radius: 50%;
        }

        .keyhole-plate::after {
            content: '';
            position: absolute;
            top: 17px;
            left: 50%;
            transform: translateX(-50%);
            width: 8px;
            height: 14px;
            background: #1e293b;
            clip-path: polygon(25% 0, 75% 0, 100% 100%, 0 100%);
        }

        /* Nachtwächter-Monster rechts vor der Tür */
        .status-scene .monster {
            top: 104px;
            left: 96px;
            width: 174px;
            height: 174px;
            z-index: 10;
        }

        .status-scene .shadow {
            bottom: 8px;
            left: 112px;
            width: 142px;
        }

        /* Kleine dunkelblaue Nachtwächter-Mütze */
        .watch-cap {
            position: absolute;
            top: -22px;
            left: 38px;
            width: 98px;
            height: 36px;
            background: linear-gradient(180deg, #3b82f6 0%, #1d4ed8 100%);
            border: 3px solid #1e3a8a;
            border-radius: 45px 45px 8px 8px;
            transform: rotate(4deg);
            z-index: 14;
            box-shadow: inset 0 4px 6px rgba(255, 255, 255, 0.25);
        }

        .watch-cap::before {
            content: '';
            position: absolute;
            bottom: -7px;
            left: -8px;
            width: 108px;
            height: 11px;
            background: #1e3a8a;
            border-radius: 8px;
        }

        .watch-cap::after {
            content: '';
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 12px;
            height: 12px;
            background: #fbbf24;
            border: 2px solid #b45309;
            border-radius: 50%;
        }

        .eyes {
            top: 50px;
            gap: 16px;
        }

        .eye {
            width: 36px;
            height: 36px;
        }

        .pupil {
            width: 19px;
            height: 19px;
        }

        .eyebrow {
            position: absolute;
            width: 24px;
            height: 4.5px;
            background: #333;
            border-radius: 3px;
            z-index: 3;
        }

        .eyebrow-left {
            top: -13px;
            left: 40px;
            transform: rotate(-16deg);
        }

        .eyebrow-right {
            top: -8px;
            right: 40px;
            transform: rotate(6deg);
        }

        .mouth {
            width: 15px;
            height: 15px;
            border: 3.5px solid #333;
            border-radius: 50%;
            background: transparent;
            bottom: 36px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* Linke Hand hält leuchtende Laterne hoch */
        .hand-left {
            top: 56px;
            left: -16px;
            z-index: 15;
        }

        .lantern {
            position: absolute;
            top: 22px;
            left: -9px;
            width: 44px;
            height: 62px;
            transform-origin: top center;
            animation: lantern-swing 3.2s ease-in-out infinite;
            z-index: 14;
        }

        /* Henkel */
        .lantern::before {
            content: '';
            position: absolute;
            top: -12px;
            left: 11px;
            width: 18px;
            height: 14px;
            border: 3px solid #334155;
            border-radius: 50% 50% 0 0;
        }

        .lantern-roof {
            width: 36px;
            height: 11px;
            margin: 0 auto;
            background: #334155;
            border-radius: 10px 10px 2px 2px;
        }

        .lantern-glass {
            width: 30px;
            height: 34px;
            margin: 0 auto;
            background: radial-gradient(circle at 50% 55%, #ffffff 0%, #fef08a 38%, #fbbf24 85%);
            border: 3px solid #334155;
            border-radius: 5px;
            box-shadow: 0 0 26px 8px rgba(251, 191, 36, 0.55);
            animation: lantern-glow 2.2s ease-in-out infinite alternate;
        }

        .lantern-base {
            width: 38px;
            height: 8px;
            margin: -1px auto 0;
            background: #1e293b;
            border-radius: 4px;
        }

        /* Rechte Hand mit schwingendem goldenem Login-Schlüsselbund */
        .hand-right {
            top: 96px;
            right: -12px;
            z-index: 15;
        }

        .key-bunch {
            position: absolute;
            top: 18px;
            left: 2px;
            width: 68px;
            height: 58px;
            transform-origin: 12px 4px;
            animation: key-jingle 2.8s ease-in-out infinite;
            z-index: 14;
        }

        .key-ring {
            position: absolute;
            top: 0;
            left: 2px;
            width: 20px;
            height: 20px;
            border: 3px solid #94a3b8;
            border-radius: 50%;
        }

        .key-tag {
            position: absolute;
            top: 16px;
            left: -4px;
            width: 16px;
            height: 24px;
            background: #f472b6;
            border: 2px solid #be185d;
            border-radius: 4px;
            transform: rotate(-18deg);
        }

        .golden-key {
            position: absolute;
            top: 12px;
            left: 14px;
            transform: rotate(38deg);
            width: 58px;
            height: 28px;
        }

        .key-bow {
            position: absolute;
            width: 20px;
            height: 20px;
            border: 5px solid #fbbf24;
            border-radius: 50%;
            left: 0;
            top: 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            background: rgba(254, 243, 199, 0.25);
        }

        .key-shaft {
            position: absolute;
            width: 32px;
            height: 6px;
            background-color: #fbbf24;
            left: 26px;
            top: 12px;
            border-radius: 0 3px 3px 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .key-teeth-1,
        .key-teeth-2 {
            position: absolute;
            width: 5px;
            background-color: #f59e0b;
            top: 18px;
            border-radius: 0 0 2px 2px;
        }

        .key-teeth-1 { left: 42px; height: 10px; }
        .key-teeth-2 { left: 50px; height: 7px; }

        @keyframes lantern-swing {
            0%, 100% { transform: rotate(-7deg); }
            50% { transform: rotate(7deg); }
        }

        @keyframes lantern-glow {
            0% { box-shadow: 0 0 18px 5px rgba(251, 191, 36, 0.4); }
            100% { box-shadow: 0 0 30px 11px rgba(251, 191, 36, 0.7); }
        }

        @keyframes key-jingle {
            0%, 100% { transform: rotate(-6deg); }
            50% { transform: rotate(10deg); }
        }
CSS,
    'scene' => <<<'HTML'
            <div class="status-scene" aria-hidden="true">
                <div class="prop login-door">
                    <div class="door-hinge hinge-top"></div>
                    <div class="door-hinge hinge-bottom"></div>
                    <div class="door-badge">LOGIN</div>
                    <div class="guest-slot">?</div>
                    <div class="keyhole-plate"></div>
                </div>

                <div class="monster">
                    <div class="watch-cap"></div>

                    <div class="eyes">
                        <div class="eyebrow eyebrow-left"></div>
                        <div class="eyebrow eyebrow-right"></div>
                        <div class="eye"><div class="pupil" id="pupil-left"></div></div>
                        <div class="eye"><div class="pupil" id="pupil-right"></div></div>
                    </div>

                    <div class="mouth"></div>

                    <div class="hand hand-left">
                        <div class="lantern">
                            <div class="lantern-roof"></div>
                            <div class="lantern-glass"></div>
                            <div class="lantern-base"></div>
                        </div>
                    </div>

                    <div class="hand hand-right">
                        <div class="key-bunch">
                            <div class="key-ring"></div>
                            <div class="key-tag"></div>
                            <div class="golden-key">
                                <div class="key-bow"></div>
                                <div class="key-shaft"></div>
                                <div class="key-teeth-1"></div>
                                <div class="key-teeth-2"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="shadow"></div>
            </div>
HTML,
];
