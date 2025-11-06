    </main>
    <footer class="border-t border-slate-800 bg-slate-950/80">
        <div class="max-w-6xl mx-auto px-4 py-6 text-sm text-slate-400 flex flex-col sm:flex-row gap-3 sm:gap-6 justify-between">
            <p>&copy; <?php echo date('Y'); ?> VidZone. Stream your world.</p>
            <div class="flex gap-4">
                <a href="#" class="hover:text-indigo-400 transition">Terms</a>
                <a href="#" class="hover:text-indigo-400 transition">Privacy</a>
                <a href="#" class="hover:text-indigo-400 transition">Help</a>
            </div>
        </div>
    </footer>
</div>
<script>
    document.addEventListener('contextmenu', (event) => event.preventDefault());
    document.addEventListener('selectstart', (event) => event.preventDefault());
    document.addEventListener('keydown', (event) => {
        if (event.ctrlKey && (event.key === '+' || event.key === '-' || event.key === '0')) {
            event.preventDefault();
        }
    });
    document.addEventListener('wheel', (event) => {
        if (event.ctrlKey) {
            event.preventDefault();
        }
    }, { passive: false });
</script>
</body>
</html>
