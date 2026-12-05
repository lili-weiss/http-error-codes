<?php
// 451 - Unavailable For Legal Reasons: Richter-Monster mit flauschiger Perücke, klopfendem Richterhammer, Klangholz und versiegelter Akte.
return [
    'code' => '451',
    'og'   => '451',
    'stylesheets' => ['/assets/error-scenes.css'],
    'css'  => <<<'CSS'
        .status-scene .monster {
            top: 80px;
            left: 38px;
            width: 186px;
            height: 186px;
            z-index: 10;
        }

        .status-scene .shadow {
            bottom: 8px;
            left: 56px;
            width: 150px;
        }

        /* Flauschige weiße Richterperücke */
        .judge-wig {
            position: absolute;
            top: -22px;
            left: -10px;
            width: 206px;
            height: 104px;
            z-index: 14;
        }

        .wig-crown {
            position: absolute;
            top: 0;
            left: 22px;
            width: 162px;
            height: 46px;
            background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
            border: 3px solid #cbd5e1;
            border-radius: 60px 60px 18px 18px;
            box-shadow: inset 0 -5px 8px rgba(148, 163, 184, 0.25), 0 4px 8px rgba(0, 0, 0, 0.08);
        }

        /* Mittelscheitel-Kerbe */
        .wig-crown::before {
            content: '';
            position: absolute;
            top: 5px;
            left: 50%;
            transform: translateX(-50%);
            width: 3px;
            height: 16px;
            background: #cbd5e1;
            border-radius: 2px;
        }

        .wig-side {
            position: absolute;
            top: 28px;
            width: 34px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .wig-left { left: 2px; }
        .wig-right { right: 2px; }

        .wig-side i {
            display: block;
            height: 20px;
            background: linear-gradient(180deg, #ffffff 0%, #e2e8f0 100%);
            border: 2.5px solid #cbd5e1;
            border-radius: 14px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }

        /* Weiße Richter-Beffchen unter dem Mund */
        .judge-collar {
            position: absolute;
            bottom: 8px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 4px;
            z-index: 12;
        }

        .judge-collar span {
            display: block;
            width: 14px;
            height: 24px;
            background: #ffffff;
            border: 2px solid #cbd5e1;
            border-radius: 2px 2px 4px 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }

        .judge-collar span:first-child { transform: rotate(7deg); }
        .judge-collar span:last-child { transform: rotate(-7deg); }

        .eyes {
            top: 54px;
            gap: 18px;
        }

        .eye {
            width: 36px;
            height: 36px;
        }

        .eyebrow {
            position: absolute;
            width: 25px;
            height: 5px;
            background: #333;
            border-radius: 3px;
            top: -10px;
            z-index: 4;
        }

        .eyebrow-left { left: 42px; transform: rotate(14deg); }
        .eyebrow-right { right: 42px; transform: rotate(-14deg); }

        .mouth {
            width: 26px;
            height: 0;
            border: 3.5px solid #333;
            border-radius: 10px;
            bottom: 44px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* --- Linke Seite: Versiegelte Gesetzes-Akte mit §-Wachssiegel --- */

        .hand-left {
            top: 122px;
            left: -10px;
            z-index: 16;
        }

        .legal-dossier {
            bottom: 14px;
            left: 6px;
            width: 96px;
            height: 76px;
            background: #fef3c7;
            border: 3px solid #b45309;
            border-radius: 6px 10px 8px 6px;
            transform: rotate(-8deg);
            z-index: 15;
            padding: 10px 8px;
            box-shadow: -4px 4px 0 #92400e, 0 6px 12px rgba(0, 0, 0, 0.18);
        }

        /* Geschwärzte Zensurbalken in der Akte */
        .redacted-line {
            display: block;
            height: 7px;
            margin: 5px 4px;
            background: #1e293b;
            border-radius: 2px;
        }

        .redacted-line.short {
            width: 62%;
        }

        .censor-tape {
            position: absolute;
            top: 26px;
            left: -6px;
            right: -6px;
            padding: 2px 0;
            background: #ef4444;
            border-top: 2px solid #991b1b;
            border-bottom: 2px solid #991b1b;
            color: #ffffff;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1px;
            text-align: center;
            transform: rotate(-6deg);
        }

        .wax-seal {
            position: absolute;
            bottom: -10px;
            right: 8px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #fb7185, #be123c);
            border: 2.5px solid #881337;
            color: #ffffff;
            font-size: 17px;
            font-weight: 900;
            line-height: 27px;
            text-align: center;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.25);
        }

        /* --- Rechte Seite: Schwingender Richterhammer & Klangholz --- */

        .gavel-arm {
            position: absolute;
            top: 112px;
            right: -24px;
            width: 32px;
            height: 32px;
            transform-origin: center center;
            animation: gavel-strike 2.6s ease-in-out infinite;
            z-index: 16;
        }

        .gavel-arm .hand-right {
            top: 0;
            right: 0;
        }

        .gavel {
            position: absolute;
            width: 52px;
            height: 24px;
            top: -46px;
            left: -8px;
        }

        .gavel-head {
            position: absolute;
            width: 52px;
            height: 24px;
            background: linear-gradient(180deg, #6d4c41 0%, #4e342e 100%);
            border: 2.5px solid #3e2723;
            border-radius: 6px;
            box-sizing: border-box;
            box-shadow: inset 0 3px 4px rgba(255, 255, 255, 0.2), 0 3px 6px rgba(0, 0, 0, 0.25);
        }

        .gavel-head::before,
        .gavel-head::after {
            content: '';
            position: absolute;
            width: 5px;
            height: 24px;
            background-color: #fbbf24;
            top: -2.5px;
            border-radius: 2px;
        }

        .gavel-head::before { left: 8px; }
        .gavel-head::after { right: 8px; }

        /* Stiel */
        .gavel::after {
            content: '';
            position: absolute;
            width: 9px;
            height: 50px;
            background: linear-gradient(90deg, #a1887f, #6d4c41);
            border-radius: 4px;
            top: 18px;
            left: 50%;
            transform: translateX(-50%);
            z-index: -1;
        }

        /* Rundes Klangholz unten rechts */
        .sound-block {
            bottom: 16px;
            right: 8px;
            width: 78px;
            height: 24px;
            background: linear-gradient(180deg, #8d6e63 0%, #5d4037 100%);
            border: 3px solid #3e2723;
            border-radius: 14px 14px 6px 6px;
            z-index: 14;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }

        .sound-block::before {
            content: '';
            position: absolute;
            top: -6px;
            left: 8px;
            right: 8px;
            height: 8px;
            background: #a1887f;
            border: 2.5px solid #3e2723;
            border-radius: 50%;
        }

        /* Kleiner Klopf-Impuls über dem Klangholz */
        .gavel-spark {
            bottom: 44px;
            right: 22px;
            color: #f59e0b;
            font-size: 20px;
            font-weight: 900;
            letter-spacing: 4px;
            text-shadow: 1px 1px 0 white;
            opacity: 0;
            z-index: 15;
            animation: strike-pop 2.6s ease-out infinite;
        }

        @keyframes gavel-strike {
            0%, 30%, 100% { transform: rotate(6deg); }
            50% { transform: rotate(56deg) translateY(8px); }
            62% { transform: rotate(34deg) translateY(2px); }
        }

        @keyframes strike-pop {
            0%, 46%, 72%, 100% { opacity: 0; transform: translateY(4px) scale(0.7); }
            52% { opacity: 1; transform: translateY(-6px) scale(1.15); }
        }
CSS,
    'scene' => <<<'HTML'
            <div class="status-scene" aria-hidden="true">
                <div class="monster">
                    <div class="judge-wig">
                        <div class="wig-crown"></div>
                        <div class="wig-side wig-left"><i></i><i></i><i></i></div>
                        <div class="wig-side wig-right"><i></i><i></i><i></i></div>
                    </div>

                    <div class="eyes">
                        <div class="eyebrow eyebrow-left"></div>
                        <div class="eyebrow eyebrow-right"></div>
                        <div class="eye"><div class="pupil" id="pupil-left"></div></div>
                        <div class="eye"><div class="pupil" id="pupil-right"></div></div>
                    </div>

                    <div class="mouth"></div>

                    <div class="judge-collar"><span></span><span></span></div>

                    <div class="hand hand-left"></div>

                    <div class="gavel-arm">
                        <div class="gavel">
                            <div class="gavel-head"></div>
                        </div>
                        <div class="hand hand-right"></div>
                    </div>
                </div>

                <div class="prop legal-dossier">
                    <span class="redacted-line"></span>
                    <span class="redacted-line short"></span>
                    <span class="redacted-line"></span>
                    <div class="censor-tape">§ 451</div>
                    <div class="wax-seal">§</div>
                </div>

                <div class="prop gavel-spark">✦ ✦</div>
                <div class="prop sound-block"></div>
                <div class="shadow"></div>
            </div>
HTML,
];
