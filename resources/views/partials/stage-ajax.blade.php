@props([
  'batchId',    // numeric
  'stageSlug',  // e.g. "chromatographic-fractionation"
  'formId' => 'stageForm',   // html id of <form>
])

@once
    {{-- CSRF token available to JS --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>[disabled]{opacity:.5;pointer-events:none}</style>
@endonce

@pushOnce('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

  const form  = document.getElementById(@js($formId));
  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const btn   = form.querySelector('[type=submit]');
    const data  = new FormData(form);
    const token = document.querySelector('meta[name="csrf-token"]').content;
    btn.disabled = true;

    try {
      const res = await fetch(
        `/batch/${@js($batchId)}/${@js($stageSlug)}/complete`,
        {
          method: 'POST',
          headers: {'X-CSRF-TOKEN': token, 'Accept':'application/json'},
          body: data
        }
      );

      if (!res.ok) throw await res.text();
      const json = await res.json();

      /* ✅ toast or alert */
      window.toast?.success?.('Stage saved!') ||
        alert('Stage saved & advanced.');

      /* optional: reload page or redirect to next stage */
      if (json.next) location.reload();
    }
    catch(err){
      console.error(err);
      window.toast?.error?.('Save failed') || alert('Save failed');
    }
    finally{
      btn.disabled = false;
    }
  });
  const btn = document.getElementById('btn_start');
  if (!btn) return;
  btn.addEventListener('click', async ()=>{
    btn.disabled = true;
    const token  = document.querySelector('meta[name="csrf-token"]').content;
    await fetch(btn.dataset.url, {method:'POST', headers:{'X-CSRF-TOKEN':token}});
    location.reload();          // reload to reveal full form
  });
});
</script>
@endpushOnce
