<script>
    document.addEventListener('DOMContentLoaded', () => {
        try {
            const menu_subitems_fe = document.getElementById('menu-subitems-fe'); 
            if (menu_subitems_fe) {
                
                const fe_items_menu = {
                    'FECO_CENTAURIS_VerComprobantes'          : ['Comprobantes Electronicos', 'nav-icon icon-file-invoice fa-2x'],
                    'FECO_CENTAURIS_VerComprobantesND'          : ['Comprobantes Electronicos ND', 'nav-icon icon-file-invoice fa-2x'],
                    'FECO_CENTAURIS_ControlND'                  : ['Control de Notas Debito', 'nav-icon icon-file-invoice fa-2x'],
                    'FECO_CENTAURIS_VerComprobantesNC'          : ['Comprobantes Electronicos NC', 'nav-icon icon-file-invoice fa-2x'],
                    'FECO_CENTAURIS_ControlNC'                  : ['Control de Notas Credito', 'nav-icon icon-file-invoice fa-2x'],
                    'FECO_CENTAURIS_Docso_ControlProveedores'   : ['Documentos Soporte ', 'nav-icon icon-file-invoice fa-2x'],
                }
        
                const item_to_search_color  = document.querySelector('#menu-subitems-fe .nav-link');
                const SubColor              = getComputedStyle(item_to_search_color).backgroundColor;
        
                const keys_items_menu = Object.keys(fe_items_menu);
                const html_items_menu = keys_items_menu.map(key => {
                    const sub_ruta              = key;
                    const [SubNombre, SubIcono] = fe_items_menu[key];
                    
                    return `<li class="nav-item">
                                <a class="nav-link " href='<?= $Base ?>${sub_ruta}' style='color:black; background: ${SubColor};  padding: 12px 5px 12px 15px;' onMouseOver="this.style.background='#e1edc5'" onMouseOut="this.style.color='black' ;this.style.background='${SubColor}'">
                                    <i style='height:1rem; width:auto; margin-right:1rem;' class='nav-icon ${SubIcono} fa-2x'></i>
                                    <p>${SubNombre}</p>
                                </a>
                            </li>`;
                }).join('');
        
                menu_subitems_fe.innerHTML += html_items_menu;
            }
            
        } catch (error) {
            console.warn("Error al crear subitems de menu de facturacion electronica " , error.message);
            
        }
    });
</script>