<?php use App\Core\View;ob_start(); ?>
<h1>Contatos</h1>
<p class="hint">As listas são privadas e ficam atreladas exclusivamente à sua conta. Outros usuários da plataforma não podem visualizar seus contatos.</p>
<p><a class="btn" href="/contatos/exportar">Exportar CSV</a></p>
<div class="card">
  <h2>Importar contatos</h2>
  <form action="/contatos/importar" method="post" enctype="multipart/form-data">
    <input type="hidden" name="_csrf" value="<?=$csrf?>">
    <label>Cole os e-mails (um por linha ou separados por vírgula)
      <textarea name="emails" placeholder="ana@exemplo.com&#10;bruno@exemplo.com, carla@exemplo.com" style="min-height:120px"></textarea>
    </label>
    <label>ou envie arquivo (TXT, CSV, XLSX, DOCX, PDF — máx. 5 MB)
      <input name="file" type="file" accept=".txt,.csv,.doc,.docx,.xls,.xlsx,.pdf">
    </label>
    <button class="btn" type="submit">Importar</button>
  </form>
</div>
<form method="get" style="margin:18px 0">
  <input name="q" value="<?=View::e($_GET['q']??'')?>" placeholder="Buscar por e-mail">
  <button class="btn btn-secondary">Buscar</button>
</form>
<form method="post" action="/contatos/excluir-em-massa">
  <input type="hidden" name="_csrf" value="<?=$csrf?>">
  <p><?=$data['total']?> contato(s) <button class="btn btn-danger">Excluir selecionados</button></p>
  <table>
    <tr><th></th><th>E-mail</th><th>Origem</th><th>Status</th><th></th></tr>
    <?php foreach($data['rows'] as $x): ?>
    <tr>
      <td><input type="checkbox" name="ids[]" value="<?=$x['id']?>"></td>
      <td><?=View::e($x['email'])?></td>
      <td><?=View::e($x['source'])?></td>
      <td><?=View::e($x['status'])?></td>
      <td><button formaction="/contatos/excluir" name="id" value="<?=$x['id']?>" class="btn btn-danger" style="padding:6px 12px;font-size:13px">Excluir</button></td>
    </tr>
    <?php endforeach ?>
  </table>
</form>
<?php $body=ob_get_clean();$title='Contatos';require __DIR__.'/layout.php'; ?>
