function deleteMenuItem(id)
{

    if(confirm("Delete this menu item?"))
    {

        fetch("../controller/ajax_delete_menu.php?id=" + id)

        .then(response => response.json())

        .then(data => {

            alert(data.message);

            document.getElementById("menu-item-" + id).remove();

        });

    }

}