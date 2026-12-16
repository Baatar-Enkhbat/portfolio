<script>
  /* テーマのちらつき防止: <head> 内で即時適用 */
  (() => { try { const t = localStorage.getItem('theme'); if (t === 'dark' || (!t && matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark'); } catch { document.documentElement.classList.add('dark'); } })();
</script>
