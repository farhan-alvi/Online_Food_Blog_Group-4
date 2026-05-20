function validateRestaurantForm()
{

    let name = document.forms["restaurantForm"]["name"].value;
    let location = document.forms["restaurantForm"]["location"].value;
    let area = document.forms["restaurantForm"]["area"].value;

    if(name == "" || location == "" || area == "")
    {
        alert("Please fill all required fields");
        return false;
    }

    return true;

}