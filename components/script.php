<!-- SCRIPT -->
<script>
function copyShare() {
  const el = document.getElementById('shareUrl');
  if (!el) return;

  const link = el.href; // ✅ get actual URL from href

  navigator.clipboard.writeText(link).then(() => {
    // ✅ show temporary "Copied!" feedback
    const originalText = el.textContent;
    el.textContent = '✅ Copied!';
    setTimeout(() => {
      el.textContent = originalText;
    }, 1200);
  }).catch(err => {
    console.error('Clipboard copy failed:', err);
    alert('Failed to copy link.');
  });
}
document.addEventListener('click', ev => {
  if(ev.target.matches('.copy-btn')){
    const n = ev.target.dataset.number;
    navigator.clipboard?.writeText(n).then(()=>{
      const btn = ev.target;
      const old = btn.textContent;
      btn.textContent='Copied';
      setTimeout(()=>btn.textContent=old,1200);
    });
  }
});
document.addEventListener("DOMContentLoaded", function () {
  // The target element ID you want to navigate to
  const targetId = "plus<?=$raw_query_q;?>";
  const targetElement = document.getElementById(targetId);

  if (targetElement) {
    // Add the hash to the URL (without reloading the page)
    //const newUrl = window.location.href.split("#")[0] + "#" + targetId;
    //history.replaceState(null, "", newUrl);

    // Smoothly scroll to the element
    //targetElement.scrollIntoView({ behavior: "smooth", block: "center" });
  }
});
</script>