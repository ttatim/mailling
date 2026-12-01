<?php ob_start(); ?>
<div class="card">
  <h1>Nova campanha</h1>
  <p class="hint">Use {nome} para personalizar com o nome do contato. A mensagem é enviada em HTML.</p>
  <form method="post" action="/campanhas" enctype="multipart/form-data">
    <input type="hidden" name="_csrf" value="<?=$csrf?>">
    <label>Nome da campanha
      <input name="title" required placeholder="Promoção de Natal">
    </label>
    <label>Assunto
      <input name="subject" required placeholder="Oferta especial para você">
    </label>
    <label>Mensagem HTML
      <textarea id="body" name="body" required placeholder="Olá, {nome}!&#10;&#10;Temos uma oferta exclusiva..." style="min-height:280px;font-family:ui-monospace,monospace"></textarea>
    </label>
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin:12px 0">
      <button type="button" class="btn btn-secondary" onclick="insertTag('b')">Negrito</button>
      <button type="button" class="btn btn-secondary" onclick="insertTag('i')">Itálico</button>
      <button type="button" class="btn btn-secondary" onclick="insertTag('a')">Link</button>
      <button type="button" class="btn btn-secondary" onclick="insertName()">Inserir {nome}</button>
    </div>
    <label>Imagem (JPEG, PNG, GIF ou WebP, até 10 MB)
      <input id="image" name="image" type="file" accept="image/*">
    </label>
    <label>Descrição da imagem
      <input name="image_description" placeholder="Banner da promoção">
    </label>
    <img id="preview" style="max-width:320px;display:none;border-radius:8px;margin:12px 0">
    <label>Site
      <input name="site" type="url" placeholder="https://suaempresa.com">
    </label>
    <label>Instagram
      <input name="instagram" type="url" placeholder="https://instagram.com/suaempresa">
    </label>
    <label>LinkedIn
      <input name="linkedin" type="url">
    </label>
    <label>Facebook
      <input name="facebook" type="url">
    </label>
    <button class="btn" type="submit">Salvar rascunho</button>
  </form>
</div>
<script>
function insertTag(tag) {
  const ta = document.getElementById('body');
  const start = ta.selectionStart, end = ta.selectionEnd;
  const sel = ta.value.substring(start, end) || 'texto';
  const open = '<' + tag + (tag === 'a' ? ' href=""' : '') + '>';
  const close = '</' + tag + '>';
  ta.value = ta.value.substring(0, start) + open + sel + close + ta.value.substring(end);
  ta.focus();
}
function insertName() {
  const ta = document.getElementById('body');
  const start = ta.selectionStart;
  ta.value = ta.value.substring(0, start) + '{nome}' + ta.value.substring(ta.selectionEnd);
  ta.focus();
}
document.getElementById('image').onchange = e => {
  const f = e.target.files[0], p = document.getElementById('preview');
  if (f) { p.src = URL.createObjectURL(f); p.style.display = 'block'; }
};
</script>
<?php $body=ob_get_clean();$title='Nova campanha';require __DIR__.'/layout.php'; ?>
