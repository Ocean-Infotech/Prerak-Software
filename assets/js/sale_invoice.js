function GetPrint()
{
    /*For Print*/
    window.print();
}

function BtnAdd()
{  var des=document.getElementById('description').value;
    var hsn=document.getElementById('hsn_code').value;
    var rate=document.getElementById('price').value;
    var gstin = document.getElementById('gst_percentage').value;
    
    // console.log(des,hsn,rate,qty);
    var i=($('#TBody tr').length-1)+1;
    /*Add Button*/
    if(des!=""){
        if(hsn!="" && rate!=""){
    $(".table tbody tr").last().after(
      '<tr id="TRow">'+
      '<th>'+i+'</th>'+
      '<td><input type="text" class="form-control" name="des[]" id="des" value="'+des+'" autocomplete="off"></td>'+
      '<td><input type="text" class="form-control" name="hsn[]" id="hsn" value="'+hsn+'"></td>'+
      '<td><input type="text" class="form-control" name="rate[]" id="rate"autocomplete="off" value="'+rate+'" data-parsley-required="false"></td>'+
      '<td><input type="text" class="form-control" name="qty[]" id="qty" onkeyup="Calc(this);" data-parsley-required="false"></td>'+
      '<input type="hidden" class="form-control" name="gstin[]" id="gstin" value="'+gstin+'" autocomplete="off" data-parsley-required="false">'+
      '<td><input type="text" class="form-control" name="amount[]" data-parsley-required="false" id="amount"></td>'+
      '<td class="NoPrint"><button type="button" class="btn btn-sm btn-danger" onclick="BtnDel(this)">X</button></td>'+   
    '</tr>'
);
    }else{
        document.getElementById('error2').innerHTML="HSN code must be filled!...";
        document.getElementById('error3').innerHTML="rate must be filled!...";
         $("#ans").html(" ");
    }
    }
    else{
      document.getElementById('error').innerHTML="product name must be entered!...";
    }
    $('#description').val("");
    $('#hsn_code').val("");
    $('#price').val("");
    $('#quantity').val("");
    $('#gst_percentage').val("");
  
}


function EdtAdd()
{
    /*Add Button*/
    var des=document.getElementById('description').value;
    var hsn=document.getElementById('hsn_code').value;
    var rate=document.getElementById('price').value;
    var gstin = document.getElementById('gst_percentage').value;
    
    // console.log(des,hsn,rate,qty);
    var i=($('#TBody tr').length)+1;
    /*Add Button*/
    if(des!=""){
    $(".table tbody tr").last().after(
      '<tr id="TRow">'+
      '<th>'+i+'</th>'+
      '<input type="hidden" value="" name="pro_id[]" id="id"></input>'+
      '<td><input type="text" class="form-control" name="des[]" id="des" value="'+des+'" autocomplete="off"></td>'+
      '<td><input type="text" class="form-control" name="hsn[]" id="hsn" value="'+hsn+'"></td>'+
      '<td><input type="text" class="form-control" name="rate[]" id="rate"autocomplete="off" onkeyup="Calc(this);" value="'+rate+'" data-parsley-required="false"></td>'+
      '<td><input type="text" class="form-control" name="qty[]" id="qty" onkeyup="Calc(this);" data-parsley-required="false"></td>'+
      '<input type="hidden" class="form-control" name="gstin[]" id="gstin" value="'+gstin+'" autocomplete="off" data-parsley-required="false">'+
      '<td><input type="text" class="form-control" name="amount[]" id="amount"></td>'+
      '<td class="NoPrint"><button type="button" class="btn btn-sm btn-danger" onclick="EdtDel(this)">X</button></td>'+   
    '</tr>'
);
}
else{
  document.getElementById('error').innerHTML="product name must be entered!...";
}
    $('#description').val("");
    $('#hsn_code').val("");
    $('#price').val("");
    $('#quantity').val("");
    $('#gst_percentage').val("");

    
}

function BtnDel(v)
{
    /*Delete Button*/
       $(v).parent().parent().remove(); 
       GetTotal();
}

function EdtDel(v)
{
    /*Delete Button*/
       var index=$(v).parent().parent().index(); 
       var product_id = document.getElementsByName("pro_id[]")[index].value;
       console.log(product_id);
       
       if (product_id != "") {
        $.ajax({
          url: "ajex_sale_party_search.php",
          method: "post",
          data: {
            delete : product_id,
          },
          success: function (response) {
            console.log(response);
          },
        });
        $(v).parent().parent().remove(); 
        GetTotal();
      } else {
        $(v).parent().parent().remove(); 
        GetTotal();
      }
}


function Calc(v)
{
    /*Detail Calculation Each Row*/
    var index = $(v).parent().parent().index();
    
    var qty = document.getElementsByName("qty[]")[index].value;
    var rate = document.getElementsByName("rate[]")[index].value;

    var amt = rate * qty;
    document.getElementsByName("amount[]")[index].value = amt.toFixed(2);

    GetTotal();
}


// function GetTotal()
// {
//     /*Footer Calculation*/   

//     var sum=0;
//     var amts =  document.getElementsByName("amount[]");
    

//     for (let index = 0; index < amts.length; index++)
//     {
//         var amt = amts[index].value;
//         sum = +(sum) +  +(amt) ; 
//     }

//     document.getElementById("FTotal").value = sum;
//     var gst=0.09;
//     var sgst = sum * gst;
//     var cgst= sgst;
//     document.getElementById("CGST").value= sgst.toFixed(2);
//     document.getElementById("SGST").value= cgst.toFixed(2);
//     var net = +(cgst) + +(sgst) + +(sum);
//     document.getElementById("FNet").value =  Math.round(net);
//     $('#PFNet').val(Math.round(net));
// }

function GetTotal()
{
    /*Footer Calculation*/   
    var sum = 0;
    var amts =  document.getElementsByName("amount[]");
    var gst = document.getElementsByName("gstin[]");

    var gstin = 0;
    
    for (let index = 0; index < amts.length; index++)
    {
        var amt = amts[index].value;
        sum = +(sum) +  +(amt) ;

        var GST = gst[index].value;

        // console.log(GST);
        var count_gstin = amt * GST;

        gstin = +(gstin) + +(count_gstin);    

    }
    document.getElementById("FTotal").value = sum;

    console.log(gstin);
    var sgst = gstin;
    var cgst = sgst;

    document.getElementById("CGST").value= sgst.toFixed(2);
    document.getElementById("SGST").value= cgst.toFixed(2);
    var net = +(cgst) + +(sgst) + +(sum);
    document.getElementById("FNet").value =  Math.round(net);
    $('#PFNet').val(Math.round(net));
}

function keypress(v){
  var index = $(v).parent().parent().index();
  var des = document.getElementsByName("description[]")[index].value;
  // alert(des);
  let searchText =des;
  console.log(searchText);
  if (searchText != "") {
    $.ajax({
      url: "ajex_sale_party_search.php",
      method: "post",
      data: {
        query1 : searchText,
      },
      success: function (response) {
        // console.log(response);
        $("#ans").html(response);
        // $("").html("");
      },
    });
  } else {
    $("#ans").html("");
  }
}


function clickBTN(v){
  // alert(v);
  let i=$('#TBody tr').length-1;

  var index = $(v).parent().parent().index();

  // console.log(index);
  if (v != "") {
      $.ajax({
        url: "ajex_sale_party_search.php",
        method: "post",
        data: {
              product : v,
        },
       dataType : 'json',
        success: function (response) {
          // console.log();
          $('#description').val(response[2]);
          $('#hsn_code').val(response[0]);
          $('#price').val(response[1]);
        //   $('#price').val(response[1]);
          $("#ans").html("");
          
        },
      });
    } else {
      $("#ans").html("");
    }


}


// add product
function add_porduct(){
     var pro_nm = $('#product_name').val();
     var hsn =$('#hsn_cd').val();
     var purchase =$('#purchase_price').val();
     var sales =$('#sales_price').val();
     var status=$('#status').val();
     
     if(pro_nm == ""){
         document.getElementById('modal_error').innerHTML="Product name must be entered!....";
     }
     else if(hsn == ""){
         document.getElementById('modal_error1').innerHTML="HSN code must be entered!....";
     }
     else if(purchase == ""){
         document.getElementById('modal_error2').innerHTML="Purchase Price must be entered!....";
     }
     else if(sales == ""){
         document.getElementById('modal_error3').innerHTML="Sales Price must be entered!....";
     }
     else if(status == ""){
         document.getElementById('modal_error4').innerHTML="Status must be entered!....";
     }
     else{
         $.ajax({
        url: "ajex_insert_product.php",
        method: "post",
        data: {
              mode:'add_product',
              product_name:pro_nm,
              hsn_code:hsn,
              purchase_price:purchase,
              sales_price:sales,
              status:status
        },
        success: function (response) {
           console.log(response);
        },
      });
      $('.madal_example').modal('hide');
    //   $('.madal_example').hide();
    //   $('.modal-backdrop').hide();
      $('#product_name').val('');
      $('#hsn_cd').val('');
      $('#purchase_price').val('');
      $('#sales_price').val('');
      $('#status').val('');
     }
}