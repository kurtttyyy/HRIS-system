<style>
    .nc-flip-grid {
        --nc-flip-tile-size: 48px;
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .nc-flip-grid::after {
        content: "";
        
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(90deg, rgb(255 255 255 / 10%) 1px, transparent 1px),
            linear-gradient(rgb(255 255 255 / 10%) 1px, transparent 1px);
        background-size: var(--nc-flip-tile-size) var(--nc-flip-tile-size);
        mask-image: linear-gradient(to bottom, #000 10%, transparent 94%);
    }

    .nc-flip-tile {
        position: absolute;
        z-index: 1;
        width: calc(var(--nc-flip-tile-size) - 2px);
        height: calc(var(--nc-flip-tile-size) - 2px);
        margin: 1px;
        box-shadow: var(--nc-hover-shadow, 0 5px 9px rgb(0 0 0 / 36%));
        transition: transform 260ms cubic-bezier(.22, 1, .36, 1), opacity 320ms ease;
    }

    .nc-flip-tile.is-hovered {
        z-index: 2;
        transform: translate3d(var(--nc-pull-x), calc(var(--nc-pull-y) - 10px), 0) scale(1.12);
    }

    .nc-flip-tile.is-leaving {
        opacity: 0;
    }

    @starting-style {
        .nc-flip-tile.is-hovered {
            opacity: 0;
            transform: translate3d(0, 0, 0) scale(1);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .nc-flip-tile { display: none; }
    }
</style>
<div class="nc-flip-grid" aria-hidden="true"></div>
    <script>
        (() => {
            const backdrop = document.currentScript.previousElementSibling;
            const region = backdrop.closest('[data-nc-grid-region]');
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
            const tileSize = parseFloat(getComputedStyle(backdrop).getPropertyValue('--nc-flip-tile-size'));
            const visibleTiles = new Map();
            let activeKey = null;

            const leaveTile = () => {
                const key = activeKey;
                const tile = visibleTiles.get(key);
                activeKey = null;
                if (!tile) return;

                tile.element.classList.remove('is-hovered');
                tile.timer = window.setTimeout(() => {
                    tile.element.classList.add('is-leaving');
                    tile.timer = window.setTimeout(() => {
                        tile.element.remove();
                        visibleTiles.delete(key);
                    }, 320);
                }, 1000);
            };

            region.addEventListener('pointermove', (event) => {
                if (event.pointerType === 'touch' || reducedMotion.matches || event.target.closest('[data-nc-grid-foreground]')) {
                    leaveTile();
                    return;
                }

                const bounds = backdrop.getBoundingClientRect();
                const pointerX = event.clientX - bounds.left;
                const pointerY = event.clientY - bounds.top;
                const x = Math.floor(pointerX / tileSize) * tileSize;
                const y = Math.floor(pointerY / tileSize) * tileSize;
                const key = `${x}:${y}`;
                let tile = visibleTiles.get(key);

                if (key !== activeKey) {
                    leaveTile();
                    activeKey = key;

                    if (tile) {
                        window.clearTimeout(tile.timer);
                        tile.element.classList.remove('is-leaving');
                    } else {
                        const element = document.createElement('span');
                        element.className = 'nc-flip-tile';
                        element.style.left = `${x}px`;
                        element.style.top = `${y}px`;
                        tile = { element, timer: null };
                        visibleTiles.set(key, tile);
                        backdrop.append(element);
                    }
                }

                tile.element.style.setProperty('--nc-pull-x', `${(pointerX - x - tileSize / 2) * 0.25}px`);
                tile.element.style.setProperty('--nc-pull-y', `${(pointerY - y - tileSize / 2) * 0.25}px`);
                tile.element.classList.add('is-hovered');
            });

            region.addEventListener('pointerleave', leaveTile);
        })();
    </script>
