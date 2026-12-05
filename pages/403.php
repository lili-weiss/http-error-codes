<?php
// 403 - Forbidden: strenges Wächter-Monster mit Ritterhelm, Wappenschild und Stopp-Lanze vor Tresortür.
return [
    'code' => '403',
    'og'   => '403',
    'stylesheets' => ['/assets/error-scenes.css'],
    'css'  => <<<'CSS'
        /* Schwere Tresortür im Hintergrund links */
        .status-scene .vault-door {
            left: 4px;
            top: 46px;
            width: 120px;
            height: 236px;
            background: linear-gradient(145deg, #cbd5e1 0%, #94a3b8 100%);
            border: 5px solid #475569;
            border-radius: 18px;
            z-index: 4;
            box-shadow: inset 0 4px 10px rgba(255, 255, 255, 0.45), 0 8px 18px rgba(15, 23, 42, 0.18);
            overflow: hidden;
        }

        .vault-light {
            position: absolute;
            top: 14px;
            left: 50%;
            transform: translateX(-50%);
            width: 34px;
            height: 12px;
            border-radius: 6px;
            background: #ef4444;
            border: 2px solid #991b1b;
            box-shadow: 0 0 10px rgba(239, 68, 68, 0.8);
            animation: alarm-pulse 1.6s ease-in-out infinite alternate;
        }

        .vault-wheel {
            position: absolute;
            top: 66px;
            left: 24px;
            width: 58px;
            height: 58px;
            border: 6px solid #475569;
            border-radius: 50%;
            background: rgba(241, 245, 249, 0.55);
            box-sizing: border-box;
        }

        .vault-wheel::before,
        .vault-wheel::after {
            content: '';
            position: absolute;
            top: 50%;
            left: -4px;
            right: -4px;
            height: 5px;
            margin-top: -2.5px;
            background: #475569;
            border-radius: 3px;
        }

        .vault-wheel::after {
            transform: rotate(90deg);
        }

        .vault-hub {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 16px;
            height: 16px;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            background: #fbbf24;
            border: 3px solid #475569;
            z-index: 2;
        }

        .vault-hazard {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 22px;
            border-top: 3px solid #475569;
            background: repeating-linear-gradient(
                135deg,
                #facc15 0 12px,
                #1e293b 12px 24px
            );
        }

        /* Wächter-Monster mit Ritterhelm */
        .status-scene .monster {
            top: 102px;
            left: 84px;
            width: 176px;
            height: 176px;
            z-index: 10;
        }

        .status-scene .shadow {
            bottom: 8px;
            left: 98px;
            width: 148px;
        }

        /* Roter Helmbusch */
        .helmet-plume {
            position: absolute;
            top: -50px;
            left: 74px;
            width: 44px;
            height: 30px;
            background: linear-gradient(135deg, #fb7185 0%, #e11d48 100%);
            border: 2.5px solid #9f1239;
            border-radius: 80% 20% 70% 30% / 70% 30% 70% 30%;
            transform-origin: bottom left;
            animation: plume-bob 2.6s ease-in-out infinite;
            z-index: 13;
        }

        /* Silberner Wächter-Helm */
        .guard-helmet {
            position: absolute;
            top: -24px;
            left: 24px;
            width: 128px;
            height: 52px;
            background: linear-gradient(135deg, #f8fafc 0%, #cbd5e1 65%, #94a3b8 100%);
            border: 3.5px solid #475569;
            border-radius: 65px 65px 10px 10px;
            z-index: 14;
            box-shadow: inset -6px -4px 10px rgba(71, 85, 105, 0.25), 0 4px 8px rgba(0, 0, 0, 0.12);
        }

        /* Hochgeklapptes Visier mit Nieten */
        .guard-helmet::before {
            content: '';
            position: absolute;
            bottom: -6px;
            left: -8px;
            width: 138px;
            height: 16px;
            background: linear-gradient(90deg, #94a3b8, #e2e8f0, #94a3b8);
            border: 3px solid #475569;
            border-radius: 10px;
        }

        .guard-helmet::after {
            content: '';
            position: absolute;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            width: 8px;
            height: 8px;
            background: #fbbf24;
            border-radius: 50%;
            box-shadow: -28px 2px 0 #64748b, 28px 2px 0 #64748b;
        }

        .eyes {
            top: 52px;
            gap: 18px;
        }

        .eye {
            width: 36px;
            height: 36px;
        }

        .pupil {
            width: 18px;
            height: 18px;
        }

        .eyebrow {
            position: absolute;
            width: 26px;
            height: 5px;
            background: #333;
            border-radius: 3px;
            top: -10px;
            z-index: 4;
        }

        .eyebrow-left { left: 38px; transform: rotate(20deg); }
        .eyebrow-right { right: 38px; transform: rotate(-20deg); }

        .mouth {
            width: 26px;
            height: 0;
            border: 3.5px solid #333;
            border-radius: 10px;
            bottom: 38px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* Linke Hand hält den Schildrand von innen */
        .hand-left {
            top: 114px;
            left: 24px;
            z-index: 16;
        }

        .status-scene .guard-shield {
            top: 86px;
            left: -28px;
            width: 68px;
            height: 82px;
            background: linear-gradient(160deg, #3b82f6 0%, #1e3a8a 100%);
            border: 5px solid #e2e8f0;
            outline: 2.5px solid #475569;
            border-radius: 12px 12px 38px 38px;
            z-index: 15;
            box-shadow: 0 6px 12px rgba(15, 23, 42, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .shield-emblem {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #ef4444;
            border: 3px solid #ffffff;
            position: relative;
        }

        .shield-emblem::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 5px;
            right: 5px;
            height: 5px;
            margin-top: -2.5px;
            background: #ffffff;
            border-radius: 2px;
        }

        /* Rechte Hand mit achteckigem STOP-Stab */
        .hand-right {
            top: 98px;
            right: -18px;
            z-index: 16;
            animation: pike-tap 3s ease-in-out infinite;
        }

        .stop-pike {
            position: absolute;
            top: -86px;
            left: -8px;
            width: 56px;
            height: 175px;
            z-index: 15;
        }

        .stop-pole {
            position: absolute;
            top: 44px;
            left: 24px;
            width: 8px;
            height: 132px;
            background: linear-gradient(90deg, #a1887f, #6d4c41);
            border-radius: 4px;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.2);
        }

        .stop-octagon {
            position: absolute;
            top: 0;
            left: 0;
            width: 56px;
            height: 56px;
            background: #ffffff;
            clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);
            display: flex;
            align-items: center;
            justify-content: center;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.22));
        }

        .stop-octagon-inner {
            width: 48px;
            height: 48px;
            background: #ef4444;
            clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 0.5px;
        }

        @keyframes alarm-pulse {
            0% { opacity: 0.55; }
            100% { opacity: 1; }
        }

        @keyframes plume-bob {
            0%, 100% { transform: rotate(-6deg); }
            50% { transform: rotate(8deg); }
        }

        @keyframes pike-tap {
            0%, 70%, 100% { transform: translateY(0); }
            82% { transform: translateY(-9px); }
            90% { transform: translateY(2px); }
        }
CSS,
    'scene' => <<<'HTML'
            <div class="status-scene" aria-hidden="true">
                <div class="prop vault-door">
                    <div class="vault-light"></div>
                    <div class="vault-wheel">
                        <div class="vault-hub"></div>
                    </div>
                    <div class="vault-hazard"></div>
                </div>

                <div class="monster">
                    <div class="helmet-plume"></div>
                    <div class="guard-helmet"></div>

                    <div class="eyes">
                        <div class="eyebrow eyebrow-left"></div>
                        <div class="eyebrow eyebrow-right"></div>
                        <div class="eye"><div class="pupil" id="pupil-left"></div></div>
                        <div class="eye"><div class="pupil" id="pupil-right"></div></div>
                    </div>

                    <div class="mouth"></div>

                    <div class="prop guard-shield">
                        <div class="shield-emblem"></div>
                    </div>
                    <div class="hand hand-left"></div>

                    <div class="hand hand-right">
                        <div class="stop-pike">
                            <div class="stop-pole"></div>
                            <div class="stop-octagon">
                                <div class="stop-octagon-inner">STOP</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="shadow"></div>
            </div>
HTML,
];
