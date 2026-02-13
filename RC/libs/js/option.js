/*
From JavaScript and Forms Tutorial at dyn-web.com
Find information and updates at http://www.dyn-web.com/tutorials/forms/
*/

// removes all option elements in select list 
// removeGrp (optional) boolean to remove optgroups
function removeAllOptions(sel, removeGrp) {
    var len, groups, par;
    if (removeGrp) {
        groups = sel.getElementsByTagName('optgroup');
        len = groups.length;
        for (var i=len; i; i--) {
            sel.removeChild( groups[i-1] );
        }
    }
    
    len = sel.options.length;
    for (var i=len; i; i--) {
        par = sel.options[i-1].parentNode;
        par.removeChild( sel.options[i-1] );
    }
}

function appendDataToSelect(sel, obj) {
    var f = document.createDocumentFragment();
    var labels = [], group, opts;
    
    function addOptions(obj) {
        var f = document.createDocumentFragment();
        var o;
        
        for (var i=0, len=obj.text.length; i<len; i++) {
            o = document.createElement('option');
            o.appendChild( document.createTextNode( obj.text[i] ) );
            
            if ( obj.value ) {
                o.value = obj.value[i];
            }
            
            f.appendChild(o);
        }
        return f;
    }
    
    if ( obj.text ) {
        opts = addOptions(obj);
        f.appendChild(opts);
    } else {
        for ( var prop in obj ) {
            if ( obj.hasOwnProperty(prop) ) {
                labels.push(prop);
            }
        }
        
        for (var i=0, len=labels.length; i<len; i++) {
            group = document.createElement('optgroup');
            group.label = labels[i];
            f.appendChild(group);
            opts = addOptions(obj[ labels[i] ] );
            group.appendChild(opts);
        }
    }
    sel.appendChild(f);
}

// anonymous function assigned to onchange event of controlling select list
document.forms['GeneForm'].elements['gene-mun'].onchange = function(e) {
    // name of associated select list
    var relName = 'gene-ofi';
    
    // reference to associated select list 
    var relList = this.form.elements[ relName ];
    
    // get data from object literal based on selection in controlling select list (this.value)
    var obj = Select_List_Data[ relName ][ this.value ];
    
    // remove current option elements
    removeAllOptions(relList, true);
    
    // call function to add optgroup/option elements
    // pass reference to associated select list and data for new options
    appendDataToSelect(relList, obj);
};

// object literal holds data for optgroup/option elements
var Select_List_Data = {
    
    // name of associated select list
    'gene-ofi': {
        
        //Ejemplo de Funcion
        //1: {
            // optgroup label
        //    'Free Scripts': {
        //        text: ['Slider Control', 'Scrollers', 'Banner Rotator'],
        //        value: ['slider', 'scrollers', 'banner']
        //    },
        //    'License': {
        //        text: ['Scrolling Divs', 'Tooltips', 'Rotate Images'],
        //        value: ['scroll', 'tooltips', 'rotate']
        //    }
        //},
        
        1: {//Abasolo OK
            'Ubicacion': {
                text: ['Oficialía 1°'],
                value: ['1']
                },
        },
        2: {//Agualeguas OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        3: {//Los Aldama OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        4: {//Allende OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        5: {//Anahuac OK
            'Ubicacion': {
            text: ['Oficialía 1°','Oficialía 2°','Oficialía 3°'],
            value: ['1','2','3']
            },
        },
        6: {//Apodaca OK
            'Ubicacion': {
            text: ['Oficialía 1°','Oficialía 2°','Oficialía 3°'],
            value: ['1','2','3']
            },
        },
        7: {//Arramberri OK
            'Ubicacion': {
            text: ['Oficialía 1°','Oficialía 2°'],
            value: ['1','2']
            },
        },
        8: {//Bustamante OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        9: {//Cadereyta Jimenez OK
            'Ubicacion': {
            text: ['Oficialía 1°', 'Oficialía 2°', 'Oficialía 3°'],
            value: ['1', '2', '3']
            },
        },
        10: {//El Carmen OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        11: {//Cerralvo OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        12: {//Ciénega de Flores OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        13: {//China OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        14: {//Doctor Arroyo OK
            'Ubicacion': {
            text: ['Oficialía 1°', 'Oficialía 2°', 'Oficialía 3°', 'Oficialía 4°'],
            value: ['1', '2', '3', '4']
            },
        },
        15: {//Doctor Coss OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        16: {//Doctor González OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        17: {//Galeana OK
            'Ubicacion': {
            text: ['Oficialía 1°','Oficialía 2°','Oficialía 3°','Oficialía 4°','Oficialía 5°','Oficialía 6°'],
            value: ['1','2','3','4','5','6']
            },
        },
        18: {//García OK
            'Ubicacion': {
            text: ['Oficialía 1°', 'Oficialía 2°', 'Oficialía 3°'],
            value: ['1','2','3']
            },
        },
        19: {//San Pedro Garza García OK
            'Ubicacion': {
            text: ['Oficialía 1°', 'Oficialía 2°', 'Oficialía 3°', 'Oficialía 4°', 'Oficialía 5°'],
            value: ['1', '2', '3', '4', '5']
            },
        },
        20: {//General Bravo OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        21: {//General Escobedo OK
            'Ubicacion': {
            text: ['Oficialía 1°', 'Oficialía 2°', 'Oficialía 3°'],
            value: ['1', '2', '3']
            },
        },
        22: {//General Terán
            'Ubicacion': {
            text: ['Oficialía 1°', 'Oficialía 2°', 'Oficialía 3°', 'Oficialía 4°', 'Oficialía 5°'],
            value: ['1', '2', '3', '4', '5']
            },
        },
        23: {//General Treviño OK
            'Ubicacion': {
            text: ['Oficialía 1°', 'Oficialía 2°'],
            value: ['1', '2']
            },
        },
        24: {//General Zaragoza OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        25: {//General Zuazua OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        26: {//Guadalupe OK
            'Ubicacion': {
            text: ['Oficialía 1°','Oficialía 2°','Oficialía 3°','Oficialía 4°','Oficialía 5°','Oficialía 6°','Oficialía 7°'],
            value: ['1','2','3','4','5','6','7']
            },
        },
        27: {//Los Herreras OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        28: {//Higueras OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        29: {//Hualahuises OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        30: {//Iturbide OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        31: {//Juárez OK
            'Ubicacion': {
            text: ['Oficialía 1°', 'Oficialía 2°'],
            value: ['1', '2']
            },
        },
        32: {//Lampazos de Naranjo
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        33: {//Linares OK
            'Ubicacion': {
            text: ['Oficialía 1°', 'Oficialía 2°'],
            value: ['1', '2']
            },
        },
        34: {//Marín OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        35: {//Melcor Ocampo OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        36: {//Mier y Noriega OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        37: {//Mina OK
            'Ubicacion': {
            text: ['Oficialía 1°','Oficialía 2°'],
            value: ['1','2']
            },
        },
        38: {//Montemorelos OK
            'Ubicacion': {
            text: ['Oficialía 1°','Oficialía 2°'],
            value: ['1','2']
            },
        },
        39: {//Monterrey OK
            'Ubicacion': {
                text: ['Pabellon','Oficialía 1°','Oficialía 2°','Oficialía 3°','Oficialía 4°','Oficialía 5°','Oficialía 6°','Oficialía 7°','Oficialía 8°','Oficialía 9°','Oficialía 10°','Oficialía 11°','Oficialía 12°','Oficialía 13°','Oficialía 14°','Oficialía 15°','Oficialía 16°','Oficialía 17°','Oficialía 18°','Oficialía 19°','Oficialía 20°','Oficialía 21°','Oficialía 22°','Oficialía 23°','Oficialía 24°','Oficialía 25°','Oficialía 26°','Oficialía 27°','Oficialía 28°','Oficialía 29°','Oficialía 30°','Oficialía 31°','Oficialía 32°'],
                value: ['0','1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16','17','18','19','20','21','22','23','24','25','26','27','28','29','30','31','32']
            },
        },
        40: {//Parás OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        41: {//Pesquería OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        42: {//Los Ramones OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        43: {//Rayones
            'Ubicacion': {
            text: ['Oficialía 1°', 'Oficialía 2°', 'Oficialía 3°', 'Oficialía 4°', 'Oficialía 5°'],
            value: ['1', '2', '3', '4', '5']
            },
        },
        44: {//Sabinas Hidalgo OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        45: {//Salinas Victoria OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        46: {//San Nicolás de los Garza OK
            'Ubicacion': {
            text: ['Oficialía 1°','Oficialía 2°','Oficialía 3°','Oficialía 4°'],
            value: ['1','2','3','4']
            },
        },
        47: {//Hidalgo OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        48: {//Santa Catarina OK
            'Ubicacion': {
            text: ['Oficialía 1°', 'Oficialía 2°', 'Oficialía 3°'],
            value: ['1', '2', '3']
            },
        },
        49: {//Santiago OK
            'Ubicacion': {
            text: ['Oficialía 1°','Oficialía 2°'],
            value: ['1', '2']
            },
        },
        50: {//Vallecillo OK
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        },
        51: {//Villaldama
            'Ubicacion': {
            text: ['Oficialía 1°'],
            value: ['1']
            },
        }
    }
    
};

// populate associated select list when page loads
window.onload = function() {
    var form = document.forms['GeneForm'];
    
    // reference to controlling select list
    var sel = form.elements['gene-mun'];
    sel.selectedIndex = 0;
    
    // name of associated select list
    var relName = 'gene-ofi';
    // reference to associated select list
    var rel = form.elements[ relName ];
    
    // get data for associated select list passing its name
    // and value of selected in controlling select list
    var data = Select_List_Data[ relName ][ sel.value ];
    
    // add options to associated select list
    appendDataToSelect(rel, data);
};
