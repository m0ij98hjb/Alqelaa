<?php
// glass.php
if (!function_exists('renderGlassSurface')) {
    function renderGlassSurface($content = '')
    {
        ?>
        <style>
            .glass-surface {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                transition: opacity 0.26s ease-out;
                min-width: 175px;
                min-height: 175px;
                border-radius: 50%;
                --glass-frost: 0;
                --glass-saturation: 1;
                --filter-id: url(#glass-filter);
            }

            .glass-surface__filter {
                width: 100%;
                height: 100%;
                pointer-events: none;
                position: absolute;
                inset: 0;
                opacity: 0;
                z-index: -1;
            }

            .glass-surface__content {
                width: 100%;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0.5rem;
                border-radius: inherit;
                position: relative;
                z-index: 1;
            }

            .glass-surface--svg {
                background: light-dark(hsl(0 0% 100% / var(--glass-frost, 0)), hsl(0 0% 0% / var(--glass-frost, 0)));
                backdrop-filter: var(--filter-id, url(#glass-filter)) saturate(var(--glass-saturation, 1));
                box-shadow:
                    0 0 2px 1px light-dark(color-mix(in oklch, black, transparent 85%), color-mix(in oklch, white, transparent 65%)) inset,
                    0 0 10px 4px light-dark(color-mix(in oklch, black, transparent 90%), color-mix(in oklch, white, transparent 85%)) inset,
                    0px 4px 16px rgba(17, 17, 26, 0.05),
                    0px 8px 24px rgba(17, 17, 26, 0.05),
                    0px 16px 56px rgba(17, 17, 26, 0.05),
                    0px 4px 16px rgba(17, 17, 26, 0.05) inset,
                    0px 8px 24px rgba(17, 17, 26, 0.05) inset,
                    0px 16px 56px rgba(17, 17, 26, 0.05) inset;
            }

            .glass-surface--fallback {
                background: rgba(255, 255, 255, 0.25);
                backdrop-filter: blur(12px) saturate(1.8) brightness(1.1);
                -webkit-backdrop-filter: blur(12px) saturate(1.8) brightness(1.1);
                border: 1px solid rgba(255, 255, 255, 0.3);
                box-shadow:
                    0 8px 32px 0 rgba(31, 38, 135, 0.2),
                    0 2px 16px 0 rgba(31, 38, 135, 0.1),
                    inset 0 1px 0 0 rgba(255, 255, 255, 0.4),
                    inset 0 -1px 0 0 rgba(255, 255, 255, 0.2);
            }

            @media (prefers-color-scheme: dark) {
                .glass-surface--fallback {
                    background: rgba(255, 255, 255, 0.1);
                    backdrop-filter: blur(12px) saturate(1.8) brightness(1.2);
                    -webkit-backdrop-filter: blur(12px) saturate(1.8) brightness(1.2);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    box-shadow:
                        inset 0 1px 0 0 rgba(255, 255, 255, 0.2),
                        inset 0 -1px 0 0 rgba(255, 255, 255, 0.1);
                }
            }

            @supports not (backdrop-filter: blur(10px)) {
                .glass-surface--fallback {
                    background: rgba(255, 255, 255, 0.4);
                    box-shadow:
                        inset 0 1px 0 0 rgba(255, 255, 255, 0.5),
                        inset 0 -1px 0 0 rgba(255, 255, 255, 0.3);
                }

                .glass-surface--fallback::before {
                    content: '';
                    position: absolute;
                    inset: 0;
                    background: rgba(255, 255, 255, 0.15);
                    border-radius: inherit;
                    z-index: -1;
                }
            }

            @supports not (backdrop-filter: blur(10px)) {
                @media (prefers-color-scheme: dark) {
                    .glass-surface--fallback {
                        background: rgba(0, 0, 0, 0.4);
                    }

                    .glass-surface--fallback::before {
                        background: rgba(255, 255, 255, 0.05);
                    }
                }
            }

            .glass-surface:focus-visible {
                outline: 2px solid light-dark(#007aff, #0a84ff);
                outline-offset: 2px;
            }
        </style>

        <div class="glass-surface glass-surface--svg">
            <svg class="glass-surface__filter" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <filter id="glass-filter" colorInterpolationFilters="sRGB" x="0%" y="0%" width="100%" height="100%">
                        <feImage
                            href="data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3ClinearGradient id='red-grad' x1='100%25' y1='0%25' x2='0%25' y2='0%25'%3E%3Cstop offset='0%25' stop-color='%230000'/%3E%3Cstop offset='100%25' stop-color='red'/%3E%3C/linearGradient%3E%3ClinearGradient id='blue-grad' x1='0%25' y1='0%25' x2='0%25' y2='100%25'%3E%3Cstop offset='0%25' stop-color='%230000'/%3E%3Cstop offset='100%25' stop-color='blue'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect x='0' y='0' width='200' height='200' fill='black'%3E%3C/rect%3E%3Crect x='0' y='0' width='200' height='200' rx='100' fill='url(%23red-grad)'/%3E%3Crect x='0' y='0' width='200' height='200' rx='100' fill='url(%23blue-grad)' style='mix-blend-mode: difference'/%3E%3Crect x='7' y='7' width='186' height='186' rx='100' fill='hsl(0 0%25 50%25 / 0.93)' style='filter:blur(11px)'/%3E%3C/svg%3E"
                            x="0" y="0" width="100%" height="100%" preserveAspectRatio="none" result="map" />
                        <feDisplacementMap in="SourceGraphic" in2="map" xChannelSelector="R" yChannelSelector="G" scale="-45"
                            result="dispRed" />
                        <feColorMatrix in="dispRed" type="matrix" values="1 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 1 0"
                            result="red" />
                        <feDisplacementMap in="SourceGraphic" in2="map" xChannelSelector="R" yChannelSelector="G" scale="-42.5"
                            result="dispGreen" />
                        <feColorMatrix in="dispGreen" type="matrix" values="0 0 0 0 0 0 1 0 0 0 0 0 0 0 0 0 0 0 1 0"
                            result="green" />
                        <feDisplacementMap in="SourceGraphic" in2="map" xChannelSelector="R" yChannelSelector="G" scale="-40"
                            result="dispBlue" />
                        <feColorMatrix in="dispBlue" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 1 0 0 0 0 0 1 0"
                            result="blue" />
                        <feBlend in="red" in2="green" mode="screen" result="rg" />
                        <feBlend in="rg" in2="blue" mode="screen" result="output" />
                        <feGaussianBlur in="output" stdDeviation="0.7" />
                    </filter>
                </defs>
            </svg>
            <div class="glass-surface__content">
                <?php echo $content; ?>
            </div>
        </div>

       
        <?php
    }
}
?>