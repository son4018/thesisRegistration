var request = new XMLHttpRequest();

request.open('GET', "https://hplussport.com/api/products/qty/30/order/name");
request.onload = function() {
    var response = request.response;
    var parsedDat = JSON.parse(response);
    console.log(parsedDat);
    var descri=parsedDat[1].description ; 
    console.log(descri) ;

    var prod = document.createElement('li');  
    prod.innerHTML = descri;
    document.body.appendChild(prod);

    //TASK 3
    var anyname = document.createElement('li');
    anyname.innerHTML= parsedDat[1].name;  
    document.body.appendChild(anyname);
    
    //TASK 4
    for(i in parsedDat){
        var anyname1 = document.createElement('li');
        anyname1.innerHTML= parsedDat[i].name;  
        document.body.appendChild(anyname1);
    //TASK 5
        var decrimage=parsedDat[i].image ; 
        var prods = document.createElement('img'); 
        prods.setAttribute('src',decrimage)
        document.body.appendChild(prods);
    
    }



}

request.send();