<?php ob_start(); ?>
<div class="card">
  <h1>Configurações de envio</h1>
  <p>Defina o nome e o e-mail que aparecerão como remetente nas suas campanhas. O envio é feito pela plataforma via PHPMailer — você não precisa informar dados de SMTP, porta ou senha.</p>
  <form id="sender-settings" method="post" action="/configuracoes/smtp">
    <input type="hidden" name="_csrf" value="<?=$csrf?>">
    <label>Nome de exibição
      <input name="display_name" required placeholder="Sua Empresa">
    </label>
    <label>E-mail remetente (From)
      <input name="from_email" type="email" required placeholder="contato@suaempresa.com">
    </label>
    <label>E-mail de resposta (opcional)
      <input name="reply_to_email" type="email" placeholder="suporte@suaempresa.com">
    </label>
    <label>Limite de envios por hora (1–200)
      <input name="hourly_limit" type="number" min="1" max="200" value="30" required>
    </label>
    <label>Limite de envios por minuto (1–30)
      <input name="minute_limit" type="number" min="1" max="30" value="5" required>
    </label>
    <p class="hint">A plataforma também aplica um limite protetivo global para evitar bloqueios. Os envios são feitos em lotes respeitando estes limites.</p>
    <button class="btn" type="submit">Salvar configurações</button>
  </form>
  <form method="post" action="/configuracoes/smtp-teste" style="margin-top:16px">
    <input type="hidden" name="_csrf" value="<?=$csrf?>">
    <button class="btn btn-secondary" type="submit">Enviar e-mail de teste</button>
  </form>
</div>
<?php if(!$isAdmin): ?>
<div class="card narrow">
  <h2>Cancelar assinatura</h2>
  <p>Ao confirmar, novas cobranças serão interrompidas. A conta será cancelada em até 10 dias e os conteúdos de campanhas serão excluídos; os dados necessários para auditoria ficam retidos por sete anos.</p>
  <form method="post" action="/configuracoes/cancelar">
    <input type="hidden" name="_csrf" value="<?=$csrf?>">
    <button class="btn btn-danger">Solicitar cancelamento</button>
  </form>
</div>
<?php endif ?>
<?php $body=ob_get_clean();$title='Configurações Mail360';require __DIR__.'/layout.php'; ?>
