
 
   
<!-- 
   // $f_name=$_POST["f_name"];
   // $l_name=$_POST["l_name"];
   // $address=$_POST["Adress"];
   // $city=$_POST["City"];
   // $postal=$_POST["code"];
   
   // echo $f_name;
   // echo $l_name;
   // echo $address;
   // echo $postal; -->

 
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
   <link rel="stylesheet" href="customer.css">
</head>
<body>
 <div>


  <h1>information the clients</h1>
    <p><a href="index.html">Add User</a></p>

  <table>
       
  <tr>
    <th>Champ</th>
    <th>Value</th>
  </tr>

  <tr>
    <td>first name</td>
    <td><?=  $_POST["f_name"] ?></td>
  </tr>

  <tr>
    <td>Last name</td>
    <td><?= $_POST["l_name"]  ?></td>
  </tr>

  <tr>
     <td>Address</td>
     <td><?= $_POST["Adress"]  ?></td>
  </tr>

  <tr>
    <td>City</td>
    <td><?= $_POST["City"]  ?></td>
  </tr>


  <tr>
    <td>Postal code</td>
    <td><?= $_POST["code"]  ?></td>
  </tr>
  </table>
 
  
  </div>
   
</body>
</html>