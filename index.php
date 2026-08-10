<!DOCTYPE html>
<html lang="pt-BR">
<head>
   <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primeira página!</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
      * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
      body{
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: radial-gradient(circle at 30% 40%, #34656d 0%, #2c4f54 70%, #234147 100%);
            padding: 40px;
          

         }
      .quadrado {
            background: radial-gradient(circle at 30% 40%, #234147 0%, #2c4f54 70%, #34656d 100%);
            width: 100%;
            max-width: 1750px;
            min-height: 850px;
            border-radius: 40px;
            padding: 80px;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
      .logo {
            position: absolute;
            align-items: center;         
            width: 2100px;
           
           
        }
      h1 {
            font-size: 7rem;
            line-height: 1.1;
            margin-bottom: 20px;
            font-weight: 700;
           
        }
      p {
            font-size: 1.3rem;
            opacity: 0.8;
            margin-bottom: 30px;
        }
      .quadradologin {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 40px;
        }
      .botaologin {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background-color: #213f44;
            opacity: 0.8;
            color: #81edff;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 30px;
            font-weight: 600;
            border: #162a2e;
            transition: all 0.3s ease;
        }
      .botaologin:hover {
            background-color: #81edff;
            color: #17423f;
            transform: translateY(-2px);
        }
      .textinhos {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 30px;
            margin-bottom: 20px;

            max-width: 520px;
        }
    .feature-item { 
         display: flex; 
         gap: 15px; 
         align-items: flex-start; 
      }
      .feature-item i { 
         font-size: 1.8rem;
         color: #81edff; 
         margin-top: 3px; 
      }
      .feature-title { 
         font-size: 1.3rem; 
         font-weight: 600; 
         color: #81edff; 
         margin-bottom: 5px; 
      }
      .feature-desc { 
         font-size: 1rem; 
         opacity: 0.7; 
         line-height: 1.4; 
      }

   </style>
</head>

<body>


<?php
$login_cookie = $_COOKIE["login"] ?? null;
?>

 <div class="quadrado">
 <img src="img/logo tcc.png" class="logo" alt="Logo Accord">

 <?php if (isset($login_cookie)): ?>
         <h1>Bem-vindo,<br><?php echo htmlspecialchars($login_cookie); ?></h1>
         <

<?php else: ?>
            <h1>Bem-vindo,<br>convidado</h1>
            
                
         <div class="quadradologin">
               <a href="login.php" class="botaologin">
               <i class="fa-solid fa-user"></i> Faça o login
         </a>
               <span class="logintexto">para acessar o site!</span>
         </div>
            <?php endif; ?>
        
      
      <div class="textinhos">
         <div class="feature-item">
                <i class="fa-solid fa-lock"></i>
                <div>
                    <div class="feature-title">Acesso restrito</div>
                    <div class="feature-desc">Somente usuários autorizados podem visualizar esta página.</div>
                </div>
            </div>
      </div>



</div>

</div>
</body>
</html>