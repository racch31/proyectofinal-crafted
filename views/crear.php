<?php
// Configurador de fórmulas. Base, sabor y presentación son obligatorios; complementos y fibra, opcionales.
$u = require_user();
$restr = restricciones_cuestionario((int)$u['id']);
$base = q("SELECT * FROM ingredientes WHERE categoria='base' AND activo=1 ORDER BY id")->fetchAll();
$sabores = q("SELECT * FROM ingredientes WHERE categoria='sabor' AND activo=1 ORDER BY id")->fetchAll();
$todosSuplementos = q("SELECT * FROM ingredientes WHERE categoria='suplemento' AND activo=1 ORDER BY id")->fetchAll();
$fibras = q("SELECT * FROM ingredientes WHERE categoria='fibra' AND activo=1 ORDER BY id")->fetchAll();
$packs = q('SELECT * FROM presentaciones WHERE activo=1 ORDER BY id')->fetchAll();
// Solo se ofrecen los complementos que corresponden a los objetivos del cuestionario.
$suplementos = array_values(array_filter($todosSuplementos, fn($ing) => isset($restr['suplementos'][$ing['nombre']])));
$ocultos = count($todosSuplementos) - count($suplementos);
$preset = (string)($_GET['preset'] ?? '');
$suggested = ['fibra' => ['Inulina' => 2], 'fuerza' => ['Creatina monohidratada' => 3], 'bienestar' => []][$preset] ?? [];
$sugiere = fn(array $lista): bool => (bool)array_filter($lista, fn($ing) => isset($suggested[$ing['nombre']]));
$usaSuplementos = $sugiere($suplementos);
$usaFibra = $sugiere($fibras);
$objetivosTexto = implode(', ', array_map(fn($o) => OBJETIVOS_CUESTIONARIO[$o], $restr['objetivos']));

/** Tarjeta con el campo de cantidad de un complemento o fibra. */
$tarjetaExtra = function (array $ing, string $grupo, array $motivos = []) use ($suggested): void {
    $un = unidad_ingrediente($ing);
    $example = ($suggested[$ing['nombre']] ?? 0) / $un['factor']; ?>
    <div class="col-md-6"><div class="surface extra-row p-3 h-100">
      <div class="d-flex gap-3 align-items-center">
        <img width="82" height="74" class="rounded object-fit-cover" src="<?=h(ingredient_image($ing))?>" alt="<?=h($ing['nombre'])?>">
        <div class="flex-grow-1">
          <div class="fw-semibold"><?=h($ing['nombre'])?></div>
          <div class="small-muted">Rango: <?=h(num_limpio($un['min']))?> a <?=h(num_limpio($un['max']))?> <?=h($un['unidad'])?></div>
          <?php if ($motivos): ?><div class="tag mt-1">Por tu objetivo: <?=h(implode(', ', $motivos))?></div><?php endif ?>
        </div>
      </div>
      <div class="input-group mt-3">
        <span class="input-group-text"><?=h($un['unidad'])?> / porción</span>
        <input aria-label="Cantidad de <?=h($ing['nombre'])?> en <?=h($un['unidad'])?>" type="number" inputmode="decimal" class="form-control extra-qty" name="extras[<?=(int)$ing['id']?>]" value="<?=h(num_limpio((float)$example))?>" min="0" max="<?=h(num_limpio($un['max']))?>" step="<?=h(num_limpio($un['paso']))?>" data-grupo="<?=h($grupo)?>" data-min="<?=h(num_limpio($un['min']))?>" data-unidad="<?=h($un['unidad'])?>" data-factor="<?=h((string)$un['factor'])?>" data-nombre="<?=h($ing['nombre'])?>" data-costo="<?=h($ing['precio_por_gramo'])?>">
      </div>
      <small class="qty-info small-muted">Opcional</small>
    </div></div>
<?php };

/** Par de opciones "Sin ..." / "Elegir ..." de un grupo opcional. */
$elegirGrupo = function (string $campo, string $grupo, bool $usa, string $sin, string $con, string $ayudaSin, string $ayudaCon): void { ?>
    <div class="row row-cols-1 row-cols-sm-2 g-3 mb-3">
      <div class="col"><label class="option-card"><input type="radio" name="<?=h($campo)?>" value="0" data-grupo="<?=h($grupo)?>" <?=$usa ? '' : 'checked'?>> <strong class="d-inline"><?=h($sin)?></strong><small class="d-block"><?=h($ayudaSin)?></small></label></div>
      <div class="col"><label class="option-card"><input type="radio" name="<?=h($campo)?>" value="1" data-grupo="<?=h($grupo)?>" <?=$usa ? 'checked' : ''?>> <strong class="d-inline"><?=h($con)?></strong><small class="d-block"><?=h($ayudaCon)?></small></label></div>
    </div>
<?php };
?>
<div class="container py-5">
  <div class="kicker mb-3">FORMULA BUILDER</div>
  <h1 style="font-size:clamp(2.4rem,4.5vw,4.5rem)">Crea tu proteína personalizada</h1>
  <p class="text-muted mb-3">6 bases · 8 sabores · 10 complementos · 7 fibras · 4 presentaciones = <strong>35 opciones</strong></p>
  <p class="mb-4"><span class="paso-etiqueta obligatorio">Obligatorio</span> Base, sabor y presentación. <span class="paso-etiqueta opcional ms-2">Opcional</span> Complementos y fibra.</p>
  <div class="notice-box small mb-4">Configurador de demostración: los máximos son reglas técnicas ficticias, <strong>no garantizan seguridad clínica</strong>. No fabricar ni consumir fórmulas sin revisión profesional. Todos los ingredientes no tienen certificación orgánica verificada.</div>

  <div class="row g-4">
    <div class="col-lg-9">
      <form method="post" action="actions.php" id="formula-builder">
        <input type="hidden" name="action" value="save_formula"><?=csrf_input()?>
        <div class="surface p-4 p-lg-5">
          <div class="row g-3 mb-4"><div class="col-md-7">
            <label class="form-label" for="formula_nombre">Nombre de tu fórmula</label>
            <input class="form-control" name="nombre" maxlength="150" id="formula_nombre" value="Mi mezcla crafted" required>
          </div></div>

          <div class="kicker mb-2">PASO 01 <span class="paso-etiqueta obligatorio">Obligatorio</span></div>
          <h3 class="mb-3">Elige tu base de proteína</h3>
          <div class="row row-cols-2 row-cols-md-3 g-3 mb-5">
            <?php foreach ($base as $ing): $bloqueo = $restr['bases_bloqueadas'][$ing['nombre']] ?? null; ?>
            <div class="col"><label class="option-card <?=$bloqueo ? 'bloqueada' : ''?>">
              <input type="radio" name="base_id" value="<?=(int)$ing['id']?>" data-nombre="<?=h($ing['nombre'])?>" data-costo="<?=h($ing['precio_por_gramo'])?>" required <?=$bloqueo ? 'disabled' : ''?>>
              <img class="option-photo" src="<?=h(ingredient_image($ing))?>" alt="">
              <strong><?=h($ing['nombre'])?></strong>
              <small><?=$bloqueo ? 'No disponible por tu cuestionario' : '25 g por porción'?></small>
            </label></div>
            <?php endforeach ?>
          </div>

          <div class="kicker mb-2">PASO 02 <span class="paso-etiqueta obligatorio">Obligatorio</span></div>
          <h3 class="mb-3">Escoge tu sabor</h3>
          <div class="row row-cols-2 row-cols-md-4 g-3 mb-5">
            <?php foreach ($sabores as $ing): ?>
            <div class="col"><label class="option-card">
              <input type="radio" name="sabor_id" value="<?=(int)$ing['id']?>" data-nombre="<?=h($ing['nombre'])?>" data-costo="<?=h($ing['precio_por_gramo'])?>" required>
              <img class="option-photo" src="<?=h(ingredient_image($ing))?>" alt="">
              <strong><?=h($ing['nombre'])?></strong>
              <small>2 g por porción</small>
            </label></div>
            <?php endforeach ?>
          </div>

          <div class="kicker mb-2">PASO 03 <span class="paso-etiqueta opcional">Opcional</span></div>
          <h3 class="mb-2">Complementos</h3>
          <?php if (!$restr['respondido']): ?>
            <input type="hidden" name="usar_complementos" value="0">
            <div class="notice-box mb-5">Los complementos se ofrecen según tus objetivos. <a href="index.php?page=cuestionario">Responde el cuestionario</a> para ver cuáles corresponden a tu perfil. Mientras tanto puedes crear tu fórmula <strong>sin complementos</strong>.</div>
          <?php elseif (!$suplementos): ?>
            <input type="hidden" name="usar_complementos" value="0">
            <div class="notice-box mb-5">Con las respuestas de tu cuestionario no hay complementos disponibles. Puedes <a href="index.php?page=cuestionario">cambiar tus respuestas</a> o seguir sin complementos.</div>
          <?php else: ?>
            <p class="small-muted">Según tu cuestionario (<?=h($objetivosTexto)?>) puedes elegir entre <?=count($suplementos)?> complementos<?php if ($ocultos): ?>; los otros <?=$ocultos?> no se muestran porque no corresponden a tus objetivos<?php endif ?>. <a href="index.php?page=cuestionario">Cambiar mis respuestas</a></p>
            <?php $elegirGrupo('usar_complementos', 'suplemento', $usaSuplementos, 'Sin complementos', 'Elegir complementos', 'Solo base y sabor', 'Cantidad por porción de cada uno'); ?>
            <div class="row g-3 mb-5 grupo-extras" data-grupo="suplemento">
              <?php foreach ($suplementos as $ing) $tarjetaExtra($ing, 'suplemento', $restr['suplementos'][$ing['nombre']]); ?>
            </div>
          <?php endif ?>

          <div class="kicker mb-2">PASO 04 <span class="paso-etiqueta opcional">Opcional</span></div>
          <h3 class="mb-2">Fibra</h3>
          <p class="small-muted">Hasta 8 g de fibra en total por porción.</p>
          <?php $elegirGrupo('usar_fibra', 'fibra', $usaFibra, 'Sin fibra', 'Elegir fibra', 'Fórmula sin fibra añadida', 'Cantidad por porción de cada una'); ?>
          <div class="row g-3 mb-5 grupo-extras" data-grupo="fibra">
            <?php foreach ($fibras as $ing) $tarjetaExtra($ing, 'fibra'); ?>
          </div>

          <div class="kicker mb-2">PASO 05 <span class="paso-etiqueta obligatorio">Obligatorio</span></div>
          <h3 class="mb-3">Elige tu presentación</h3>
          <div class="row row-cols-1 row-cols-sm-2 g-3 mb-4">
            <?php foreach ($packs as $p): ?>
            <div class="col"><label class="option-card">
              <input type="radio" name="presentacion_id" value="<?=(int)$p['id']?>" data-porciones="<?=(int)$p['porciones']?>" data-precio="<?=h($p['precio_base'])?>" data-nombre="<?=h($p['nombre'])?>" required>
              <strong><?=h($p['nombre'])?></strong>
              <small><?=h($p['descripcion'])?></small>
            </label></div>
            <?php endforeach ?>
          </div>
          <p class="small-muted">Barritas: limitaciones técnicas de textura y estabilidad deben ser validadas por el fabricante.</p>
          <button class="btn btn-brand btn-lg mt-2" id="ver-lista-final">Ver mi lista final →</button>
          <p class="small-muted mt-2 mb-0">Verás la lista completa de tu fórmula antes de añadirla al carrito.</p>
        </div>
      </form>
    </div>

    <div class="col-lg-3">
      <aside class="surface formula-summary p-3 p-xl-4">
        <div class="kicker mb-2">EN TIEMPO REAL</div>
        <h4>Mi fórmula</h4>
        <img src="assets/img/pack.svg" alt="Empaque ilustrativo crafted" class="img-fluid rounded mb-3">
        <div class="small">
          <p><strong>Base:</strong> <span id="preview-base">—</span></p>
          <p><strong>Sabor:</strong> <span id="preview-sabor">—</span></p>
          <p><strong>Complementos:</strong> <span id="preview-suplemento">Sin complementos</span></p>
          <p><strong>Fibra:</strong> <span id="preview-fibra">Sin fibra</span></p>
          <p><strong>Presentación:</strong> <span id="preview-pack">—</span></p>
          <p><strong>Peso:</strong> <span id="preview-grams">—</span></p>
        </div>
        <hr>
        <h4 id="preview-price">—</h4>
        <p class="small-muted">Precio estimado. Se recalcula y valida en el servidor.</p>
      </aside>
    </div>
  </div>
</div>

<!-- Lista final: resumen completo de la fórmula antes de guardarla -->
<div class="modal fade" id="lista-final" tabindex="-1" aria-labelledby="lista-final-titulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="lista-final-titulo">Tu lista final</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p class="fw-semibold mb-2" id="lista-final-nombre"></p>
        <table class="table align-middle mb-3">
          <thead><tr><th>Ingrediente</th><th class="text-end">Por porción</th></tr></thead>
          <tbody id="lista-final-filas"></tbody>
        </table>
        <div class="d-flex justify-content-between"><span>Presentación</span><strong id="lista-final-pack"></strong></div>
        <div class="d-flex justify-content-between"><span>Peso por porción</span><strong id="lista-final-peso"></strong></div>
        <hr>
        <div class="d-flex justify-content-between align-items-baseline"><span>Precio estimado</span><span class="h4 mb-0" id="lista-final-precio"></span></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-brand" data-bs-dismiss="modal">Seguir editando</button>
        <button type="button" class="btn btn-brand" id="confirmar-formula">Confirmar y añadir al carrito →</button>
      </div>
    </div>
  </div>
</div>
