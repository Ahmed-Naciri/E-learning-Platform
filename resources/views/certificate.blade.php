<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate of Completion</title>
    <style>
* {
  box-sizing: border-box;
}

@media print{
  .no-print, .no-print *{
    display: none !important;
  } 
  .print-m-0{
    margin: 0 !important;
  }
} 

.btn{
  padding: 10px 17px; 
  border-radius: 3px; 
  background: #f4b71a; 
  border: none; 
  font-size: 12px; 
  margin: 10px 5px;
}

.toolbar{
  background: #333; 
  width: 100vw; 
  position: fixed; 
  left: 0; 
  top: 0; 
  text-align: center;
}

.cert-container {
  margin:65px 0 10px 0; 
  width: 100%; 
  display: flex; 
  justify-content: center;
}

.cert {
  width:600px; 
  height:600px; 
  padding:15px 20px; 
  text-align:center; 
  position: relative; 
  z-index: -1;
}

.cert-bg {
  position: absolute; 
  left: 0px; 
  top: 0; 
  z-index: -1;
  width: 100%;
}

.cert-content {
  width:550px; 
  height:470px; 
  padding:30px 30px 30px 30px; 
  text-align:center;
  font-family: Arial, Helvetica, sans-serif;
  
}

h1 {
  font-size:44px;
}

p {
  font-size:25px;
}

small {
  font-size: 14px;
  line-height: 12px;
}

.bottom-txt {
  padding: 12px 5px; 
  display: flex; 
  justify-content: space-between;
  font-size: 16px;
}

.bottom-txt * {
  white-space: nowrap !important;
}

.other-font {
  font-family: Cambria, Georgia, serif;
  font-style: italic;
}

.ml-215 {
  margin-left: 215px;
}

.signature-container {
    display: flex;
  align-items: center;
  justify-content: flex-end; /* Aligns items to the right */
  margin-top: 20px;
  
}

.signature-container img {
  height: 80px; /* Adjust size as needed */
  margin-left: 10px;
  float: left;
}
    </style>
</head>
<body>
<div class="cert-container print-m-0">
      <div id="content2" class="cert">
        <img
          src="https://edgarsrepo.github.io/certificate.png"
          class="cert-bg"
          alt=""
        />
        <div class="cert-content">
          <h1 class="other-font">Certificat de Réussite</h1>
          <h3>Ce certificat est décerné à</h3>
          <span style="font-size: 30px;">{{ $apprenantNom }}</span>
          <br /><br />
          <span class="other-font"
            ><i><b>pour avoir réussi avec succès la formation intitulé</b></i></span
          >
          <br />
          <span style="font-size: 40px;"><b>{{ $quizTitle }}</b></span>
          <br />
          <div class="signature-container">
            <small>Date : {{ $date }}</small><br>
            <img src="https://toppng.com/uploads/preview/signature-png-11553950041rgwzi6agi9.png" alt="Signature">
          </div>
          <br /><br /><br /><br />
          <small></small>
          <div class="bottom-txt">
            <span></span>
            <span></span>
          </div>
        </div>
      </div>
    </div>

</body>
</html>
