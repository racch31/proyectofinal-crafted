'use strict';
document.addEventListener('DOMContentLoaded',()=>{
  const formula=document.getElementById('formula-builder');
  // 0.30000000000000004 -> "0.3": quita decimales sobrantes de las operaciones con punto flotante.
  const limpio=n=>String(+(+n).toFixed(4));
  if(formula){
    const $=id=>document.getElementById(id);
    const elegido=nombre=>formula.querySelector('input[name='+nombre+']:checked');
    const dinero=n=>n.toLocaleString('es-MX',{style:'currency',currency:'MXN'});
    const TITULOS={suplemento:'Complementos',fibra:'Fibra'};
    const VACIO={suplemento:'Sin complementos',fibra:'Sin fibra'};
    let resumen=null; // última fórmula calculada; la usa la lista final

    // "Sin complementos" / "Sin fibra": oculta el grupo, pone sus cantidades en 0 y no las envía.
    const aplicarGrupo=grupo=>{
      const radio=formula.querySelector('input[type=radio][data-grupo='+grupo+']:checked');
      const usar=!radio||radio.value==='1';
      const caja=formula.querySelector('.grupo-extras[data-grupo='+grupo+']');
      if(caja) caja.hidden=!usar;
      formula.querySelectorAll('.extra-qty[data-grupo='+grupo+']').forEach(el=>{
        if(!usar){el.value='0';el.dataset.previo='0';}
        el.disabled=!usar;
      });
    };

    const update=()=>{
      const base=elegido('base_id'), sabor=elegido('sabor_id'), pack=elegido('presentacion_id');
      const portions=pack?+pack.dataset.porciones:0;
      let costoPorcion=0, totalG=0;
      const filas=[]; // [categoría, nombre, cantidad con unidad]
      [[base,25,'Base'],[sabor,2,'Sabor']].forEach(([input,qty,categoria])=>{
        if(!input) return;
        costoPorcion+= +input.dataset.costo*qty; totalG+=qty; filas.push([categoria,input.dataset.nombre,qty+' g']);
      });
      const porGrupo={suplemento:[],fibra:[]};
      formula.querySelectorAll('.extra-qty').forEach(el=>{
        // Cada campo se captura en su unidad (g, mg o µg); data-factor la convierte a gramos.
        const qty=el.disabled?0:+(el.value||0), grams=qty*(+el.dataset.factor||1), min=+el.dataset.min||0;
        if(qty>0){
          costoPorcion+= +el.dataset.costo*grams; totalG+=grams;
          const texto=limpio(qty)+' '+el.dataset.unidad;
          porGrupo[el.dataset.grupo].push(el.dataset.nombre+' '+texto);
          filas.push([TITULOS[el.dataset.grupo],el.dataset.nombre,texto]);
        }
        const message=el.closest('.extra-row')?.querySelector('.qty-info');
        if(message){message.textContent=qty>+el.max?'Supera el máximo permitido': qty>0&&qty<min?'Menor al mínimo permitido': qty>0?'Añadido':'Opcional';}
      });
      const falta='Falta elegir';
      $('preview-base').textContent=base?base.dataset.nombre:falta;
      $('preview-sabor').textContent=sabor?sabor.dataset.nombre:falta;
      $('preview-pack').textContent=pack?pack.dataset.nombre:falta;
      [['preview-base',base],['preview-sabor',sabor],['preview-pack',pack]].forEach(([id,ok])=>$(id).classList.toggle('falta',!ok));
      Object.keys(porGrupo).forEach(g=>{$('preview-'+g).textContent=porGrupo[g].join(', ')||VACIO[g];});
      $('preview-grams').textContent=base&&sabor?totalG.toFixed(1)+' g por porción':'—';
      const completo=base&&sabor&&pack;
      const precio=completo?dinero((+pack.dataset.precio+costoPorcion*portions)*1.65+65):null;
      $('preview-price').textContent=precio||'Elige base, sabor y presentación';
      $('preview-price').classList.toggle('precio-pendiente',!completo);
      resumen=completo?{filas,porGrupo,pack:pack.dataset.nombre,peso:totalG.toFixed(1)+' g',precio}:null;
    };

    // Al usar las flechas o salir del campo, la cantidad se ajusta al rango del ingrediente:
    // de 0 sube directo al mínimo, por debajo del mínimo regresa a 0 y nunca pasa del máximo.
    formula.querySelectorAll('.extra-qty').forEach(el=>{
      el.dataset.previo=el.value||'0';
      el.addEventListener('change',()=>{
        const min=+el.dataset.min||0, max=+el.max, previo=+el.dataset.previo||0;
        let v=+(el.value||0);
        if(!isFinite(v)||v<=0) v=0;
        else if(v<min) v=v>previo?min:0;
        else if(v>max) v=max;
        el.value=limpio(v);el.dataset.previo=el.value;
      });
    });
    formula.querySelectorAll('input[type=radio][data-grupo]').forEach(r=>r.addEventListener('change',()=>aplicarGrupo(r.dataset.grupo)));
    ['suplemento','fibra'].forEach(aplicarGrupo);
    formula.addEventListener('input',update);formula.addEventListener('change',update);update();

    // Lista final: antes de guardar se muestra todo lo elegido para que el usuario lo confirme.
    const modalEl=$('lista-final');
    let confirmado=false;
    formula.addEventListener('submit',ev=>{
      if(confirmado||!modalEl||!window.bootstrap||!resumen) return; // sin ventana disponible se guarda directo
      ev.preventDefault();
      $('lista-final-nombre').textContent=formula.querySelector('#formula_nombre').value;
      const cuerpo=$('lista-final-filas');cuerpo.replaceChildren();
      const fila=(categoria,nombre,cantidad)=>{
        const tr=document.createElement('tr'), td1=document.createElement('td'), td2=document.createElement('td');
        const etiqueta=document.createElement('div');etiqueta.className='small-muted';etiqueta.textContent=categoria;
        const texto=document.createElement('div');texto.textContent=nombre;
        td1.append(etiqueta,texto);td2.className='text-end';td2.textContent=cantidad;tr.append(td1,td2);cuerpo.append(tr);
      };
      resumen.filas.forEach(f=>fila(...f));
      Object.keys(VACIO).forEach(g=>{if(!resumen.porGrupo[g].length) fila(TITULOS[g],VACIO[g],'—');});
      $('lista-final-pack').textContent=resumen.pack;
      $('lista-final-peso').textContent=resumen.peso;
      $('lista-final-precio').textContent=resumen.precio;
      window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
    });
    $('confirmar-formula')?.addEventListener('click',()=>{confirmado=true;formula.submit();});
  }
  document.querySelectorAll('[data-confirm]').forEach(el=>el.addEventListener('click',ev=>{if(!confirm(el.dataset.confirm)) ev.preventDefault();}));
});
