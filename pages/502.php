<?php
// 502 - Bad Gateway: Vermittlungs-Monster mit Headset versucht funkensprühend das Kabel zwischen Gateway und Server zu verbinden.
return [
    'code' => '502',
    'og'   => '502',
    'stylesheets' => ['/assets/error-scenes.css'],
    'css'  => <<<'CSS'
        .status-scene .monster {
            top: 72px;
            left: 48px;
            width: 184px;
            height: 184px;
            z-index: 10;
        }

        .status-scene .shadow {
            bottom: 8px;
            left: 66px;
            width: 148px;
        }

        /* --- Vermittlungs-Headset auf dem Kopf ------------------------------- */

        .headset-band {
            position: absolute;
            top: -16px;
            left: 14px;
            width: 156px;
            height: 68px;
            border: 6px solid #334155;
            border-bottom: 0;
            border-radius: 85px 85px 0 0;
            box-sizing: border-box;
            z-index: 13;
        }

        .earcup {
            position: absolute;
            top: 40px;
            width: 18px;
            height: 36px;
            background: linear-gradient(180deg, #64748b 0%, #334155 100%);
            border: 3px solid #1e293b;
            border-radius: 10px;
            box-sizing: border-box;
            z-index: 14;
        }

        .earcup-left { left: -10px; }
        .earcup-right { right: -10px; }

        .boom-mic {
            position: absolute;
            top: 66px;
            left: -4px;
            width: 38px;
            height: 22px;
            border-left: 3.5px solid #334155;
            border-bottom: 3.5px solid #334155;
            border-radius: 0 0 0 16px;
            z-index: 14;
        }

        .boom-mic::after {
            content: '';
            position: absolute;
            right: -7px;
            bottom: -5px;
            width: 11px;
            height: 8px;
            background: #1e293b;
            border-radius: 5px;
        }

        /* Schweißtropfen & angestrengter Gesichtsausdruck */
        .sweat-drop {
            position: absolute;
            width: 12px;
            height: 18px;
            background-color: #81d4fa;
            border-radius: 0 50% 50% 50%;
            transform: rotate(45deg);
            top: 18px;
            right: 26px;
            z-index: 14;
            animation: sweat-pulse 2s infinite ease-in-out;
        }

        .eyes {
            top: 44px;
            gap: 18px;
        }

        .eye {
            width: 36px;
            height: 36px;
        }

        .eyebrow {
            position: absolute;
            width: 24px;
            height: 4.5px;
            background: #333;
            border-radius: 3px;
            top: -10px;
            z-index: 4;
        }

        .eyebrow-left { left: 40px; transform: rotate(-14deg); }
        .eyebrow-right { right: 40px; transform: rotate(14deg); }

        .mouth {
            width: 24px;
            height: 8px;
            border: 3.5px solid #333;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.7);
            bottom: 68px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* --- Stecker, Buchse & Funkenflug vor dem Bauch ---------------------- */

        .plug-arm {
            position: absolute;
            top: 126px;
            left: 8px;
            display: flex;
            align-items: center;
            z-index: 16;
            animation: tug-plug 1.4s ease-in-out infinite alternate;
        }

        .plug-arm .hand-left {
            position: relative;
            top: 0;
            left: 0;
            width: 28px;
            height: 28px;
        }

        .plug-head {
            width: 24px;
            height: 22px;
            margin-left: -4px;
            background: linear-gradient(180deg, #94a3b8 0%, #64748b 100%);
            border: 2.5px solid #1e293b;
            border-radius: 5px 3px 3px 5px;
            box-sizing: border-box;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.18);
        }

        .plug-prongs {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 13px;
        }

        .prong {
            width: 9px;
            height: 4px;
            background: #e2e8f0;
            border: 1.5px solid #334155;
            border-left: 0;
            border-radius: 0 3px 3px 0;
            box-sizing: border-box;
        }

        .socket-arm {
            position: absolute;
            top: 126px;
            right: 8px;
            display: flex;
            flex-direction: row-reverse;
            align-items: center;
            z-index: 16;
            animation: tug-socket 1.4s ease-in-out infinite alternate;
        }

        .socket-arm .hand-right {
            position: relative;
            top: 0;
            right: 0;
            width: 28px;
            height: 28px;
        }

        .socket-head {
            width: 24px;
            height: 24px;
            margin-right: -4px;
            background: linear-gradient(180deg, #94a3b8 0%, #64748b 100%);
            border: 2.5px solid #1e293b;
            border-radius: 3px 5px 5px 3px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-evenly;
            padding-left: 4px;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.18);
        }

        .socket-hole {
            width: 7px;
            height: 4px;
            background: #0f172a;
            border-radius: 1.5px;
        }

        /* Elektrischer Funke in der Lücke */
        .cable-spark {
            position: absolute;
            top: 120px;
            left: 50%;
            transform: translateX(-50%);
            color: #f59e0b;
            font-size: 24px;
            font-weight: 900;
            text-shadow: 0 0 8px #fef08a, 1px 1px 0 #ffffff;
            z-index: 17;
            animation: spark-flash 1.4s ease-in-out infinite alternate;
        }

        /* --- Linke & rechte Server-Boxen mit Verbindungskabeln --------------- */

        .status-scene .node-box {
            bottom: 18px;
            width: 74px;
            height: 52px;
            background: linear-gradient(180deg, #e2e8f0 0%, #cbd5e1 100%);
            border: 3px solid #475569;
            border-radius: 9px;
            padding-top: 8px;
            z-index: 12;
            box-shadow: 0 5px 10px rgba(15, 23, 42, 0.15);
        }

        .node-gateway {
            left: 0;
        }

        .node-upstream {
            right: 0;
            transform: rotate(5deg);
            border-color: #b91c1c;
            background: linear-gradient(180deg, #fee2e2 0%, #fecaca 100%);
        }

        .node-title {
            display: block;
            font-size: 9.5px;
            font-weight: 900;
            letter-spacing: 0.5px;
            color: #334155;
        }

        .node-upstream .node-title {
            color: #991b1b;
        }

        .node-leds {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-top: 7px;
        }

        .led {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .led-ok {
            background: #22c55e;
            box-shadow: 0 0 6px #22c55e;
        }

        .led-err {
            background: #ef4444;
            box-shadow: 0 0 6px #ef4444;
            animation: err-blink 0.5s infinite alternate;
        }

        .led-off {
            background: #94a3b8;
        }

        .upstream-glitch {
            position: absolute;
            top: -28px;
            right: 6px;
            padding: 1px 7px;
            border-radius: 8px;
            background: #ef4444;
            color: #ffffff;
            font-size: 11px;
            font-weight: 900;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.18);
        }

        /* Geschwungene Kabel von den Boxen zu den Händen */
        .status-scene .patch-cord {
            bottom: 68px;
            width: 52px;
            height: 48px;
            z-index: 11;
        }

        .status-scene .cord-left {
            left: 24px;
            border-top: 5px solid #334155;
            border-left: 5px solid #334155;
            border-radius: 28px 0 0 0;
        }

        .status-scene .cord-right {
            right: 24px;
            border-top: 5px dashed #991b1b;
            border-right: 5px dashed #991b1b;
            border-radius: 0 28px 0 0;
        }

        @keyframes sweat-pulse {
            0%, 100% { transform: rotate(45deg) scale(1); opacity: 0.75; }
            50% { transform: rotate(45deg) scale(1.15); opacity: 1; }
        }

        @keyframes tug-plug {
            0% { transform: translateX(6px); }
            100% { transform: translateX(0); }
        }

        @keyframes tug-socket {
            0% { transform: translateX(-6px); }
            100% { transform: translateX(0); }
        }

        @keyframes spark-flash {
            0%, 35% { opacity: 1; transform: translateX(-50%) scale(1.15); }
            75%, 100% { opacity: 0.15; transform: translateX(-50%) scale(0.75); }
        }

        @keyframes err-blink {
            0% { opacity: 1; }
            100% { opacity: 0.25; }
        }
CSS,
    'scene' => <<<'HTML'
            <div class="status-scene" aria-hidden="true">
                <div class="prop patch-cord cord-left"></div>
                <div class="prop patch-cord cord-right"></div>

                <div class="prop node-box node-gateway label">
                    <span class="node-title">GATEWAY</span>
                    <div class="node-leds">
                        <span class="led led-ok"></span>
                        <span class="led led-ok"></span>
                    </div>
                </div>

                <div class="prop node-box node-upstream label">
                    <span class="upstream-glitch">!?!</span>
                    <span class="node-title">UPSTREAM</span>
                    <div class="node-leds">
                        <span class="led led-err"></span>
                        <span class="led led-off"></span>
                    </div>
                </div>

                <div class="monster">
                    <div class="headset-band"></div>
                    <div class="earcup earcup-left"></div>
                    <div class="earcup earcup-right"></div>
                    <div class="boom-mic"></div>

                    <div class="sweat-drop"></div>

                    <div class="eyes">
                        <div class="eyebrow eyebrow-left"></div>
                        <div class="eyebrow eyebrow-right"></div>
                        <div class="eye"><div class="pupil" id="pupil-left"></div></div>
                        <div class="eye"><div class="pupil" id="pupil-right"></div></div>
                    </div>

                    <div class="mouth"></div>

                    <div class="plug-arm">
                        <div class="hand hand-left"></div>
                        <div class="plug-head"></div>
                        <div class="plug-prongs">
                            <div class="prong"></div>
                            <div class="prong"></div>
                        </div>
                    </div>

                    <span class="cable-spark">⚡</span>

                    <div class="socket-arm">
                        <div class="hand hand-right"></div>
                        <div class="socket-head">
                            <div class="socket-hole"></div>
                            <div class="socket-hole"></div>
                        </div>
                    </div>
                </div>

                <div class="shadow"></div>
            </div>
HTML,
];
