<div class="cursor-dot" id="cursorDot" aria-hidden="true"></div>
<div class="cursor-ring" id="cursorRing" aria-hidden="true"></div>

@once
@push('scripts')
<script>
    (function() {
        const dot = document.getElementById('cursorDot');
        const ring = document.getElementById('cursorRing');
        if (!dot || !ring) return;

        // Sembunyikan di touch device
        if (window.matchMedia('(pointer: coarse)').matches) {
            dot.style.display = 'none';
            ring.style.display = 'none';
            document.body.style.cursor = 'auto';
            return;
        }

        document.addEventListener('mousemove', e => {
            dot.style.left = e.clientX + 'px';
            dot.style.top = e.clientY + 'px';
            ring.style.left = e.clientX + 'px';
            ring.style.top = e.clientY + 'px';
        }, {
            passive: true
        });

        const targets = 'a, button, [data-hover], input, select, textarea, label';
        document.querySelectorAll(targets).forEach(el => {
            el.addEventListener('mouseenter', () => ring.classList.add('hovered'));
            el.addEventListener('mouseleave', () => ring.classList.remove('hovered'));
        });

        // Observer untuk elemen yang ditambah secara dinamis
        const observer = new MutationObserver(() => {
            document.querySelectorAll(targets).forEach(el => {
                if (el.dataset.cursorBound) return;
                el.dataset.cursorBound = '1';
                el.addEventListener('mouseenter', () => ring.classList.add('hovered'));
                el.addEventListener('mouseleave', () => ring.classList.remove('hovered'));
            });
        });
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    })();
</script>
@endpush
@endonce