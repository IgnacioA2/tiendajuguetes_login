
/*Ejecutar función en el evento click*/
document.getElementById("btn_open").addEventListener("click", open_close_menu);

//Declaracion de variables
    var side_menu = document.getElementById("menu_sidee");
    var btn_open = document.getElementById("btn_open");
    var body = document.getElementById("body");

//Eento para mostrar y ocultar el menu
    function open_close_menu(){
        body.classList.toggle("body_move");
        side_menu.classList.toggle("menu__side_move");
    }

//Si el ancho de la pagina es menor a 760px, ocultara el menú al recargar la página
    
        if (window.innerWidth < 760){

            body.classList.add("body_move");
            side_menu.classList.add("menu__side_move");
        }

//Haciendo el menu responsive 

    window.addEventListener("resize", function(){

        if (window.innerWidth > 760){

            body.classList.remove("body_move");
            side_menu.classList.remove("menu__side_move");
        }

        if (window.innerWidth < 760){

            body.classList.add("body_move");
            side_menu.classList.add("menu__side_move");
        }
});