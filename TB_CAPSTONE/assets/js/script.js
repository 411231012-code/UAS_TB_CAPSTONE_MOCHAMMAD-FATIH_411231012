// =======================
// WELCOME
// =======================

function welcome(){

alert("Selamat datang di TB Capstone Project");

}




// =======================
// LOGIN
// =======================


function login(){


let username =
document.getElementById("username").value;


let password =
document.getElementById("password").value;



if(username=="admin" && password=="12345"){


alert("Login berhasil");


window.location.href="home.html";


}

else{


alert("Username atau password salah");


}


return false;


}




// =======================
// CRUD STOCK
// =======================



let dataStock =
JSON.parse(localStorage.getItem("barang")) || [];



let editIndex = -1;



document.addEventListener("DOMContentLoaded",function(){


let form =
document.getElementById("stockForm");


if(form){


form.addEventListener("submit",function(e){


e.preventDefault();



let nama =
document.getElementById("nama").value;


let kategori =
document.getElementById("kategori").value;


let jumlah =
document.getElementById("jumlah").value;



if(editIndex == -1){


dataStock.push({

nama:nama,

kategori:kategori,

jumlah:jumlah


});


}

else{


dataStock[editIndex]={

nama:nama,

kategori:kategori,

jumlah:jumlah

};


editIndex=-1;


}




localStorage.setItem(
"barang",
JSON.stringify(dataStock)
);



form.reset();


tampilData();



});


}



tampilData();



});





function tampilData(){


let table =
document.getElementById("dataBarang");



if(!table)
return;



table.innerHTML="";



dataStock.forEach(function(item,index){



table.innerHTML += `


<tr>


<td>
${index+1}
</td>


<td>
${item.nama}
</td>


<td>
${item.kategori}
</td>


<td>
${item.jumlah}
</td>


<td>


<button onclick="editData(${index})">
Edit
</button>


<button onclick="hapusData(${index})">
Hapus
</button>


</td>



</tr>


`;



});


}




function editData(index){


let barang =
dataStock[index];



document.getElementById("nama").value =
barang.nama;


document.getElementById("kategori").value =
barang.kategori;


document.getElementById("jumlah").value =
barang.jumlah;



editIndex=index;


}





function hapusData(index){



let konfirmasi =
confirm("Yakin ingin menghapus data?");



if(konfirmasi){


dataStock.splice(index,1);



localStorage.setItem(
"barang",
JSON.stringify(dataStock)
);



tampilData();



}



}