<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
    <header class="header"> 
        <div class="menu container">
           <a href="https://journey.coca-cola.com/inicio" class="logo"> <img src="Imagenes/logo.png" alt="" ></a>
           <input type="checkbox" id="menu"/>
           <label for="menu">
                <img src="Imagenes/menu.svg" class="menu-icono" alt="">
           </label>
           <nav class="navbar">
            <ul>
               <li><a href="https://www.coca-cola.com.mx/">México</a></li> 
               <li><a href="https://www.coca-colamexico.com.mx/noticias">Noticias</a></li> 
               <li><a href="https://www.coca-colaentuhogar.com/productos.html?gad=1&gclid=CjwKCAjwscGjBhAXEiwAswQqNEgLXCBmZPcm89-9whsMBCSGF4GHbO0eU-_ISSExd55XwSsrQItcQxoC76wQAvD_BwE">Productos</a></li> 
               <li><a href="https://journey.coca-cola.com/contacto">Contacto</a></li> 
            </ul>
           </nav>
           <div class="socials-1">
                <a href="https://www.instagram.com/cocacolamx/"><img src="Imagenes/r1.svg" alt=""></a>
                <a href="https://www.youtube.com/channel/UCO02nrsyRS6bzxkxDbVhehQ"><img src="Imagenes/r2.svg" alt=""></a>
                <a href="https://www.facebook.com/CocaColaMx/"><img src="Imagenes/r3.svg" alt=""></a>
           </div>
        </div>

        <div class="header-content container">
            <div class="header-txt">
                <h1>Coca-Cola</h1>
                <p>
                    En 1886, el Dr. John Pemberton sirvió la primera Coca-Cola en el mundo. 
                    Desde entonces, no hemos dejado de sorprenderte.
                    Nuestro compromiso es refrescar al mundo y hacer la diferencia. 
                    Un conjunto de acciones enfocadas a lograr Un Mundo Sin Residuos
                </p>
                <a href="https://journey.coca-cola.com/nuestra-compania" class="btn-1">+Información</a>
            </div>
            <div class="=header-img">
                <img src="Imagenes/header.png" alt="">
            </div>
        </div>
    </header>

    <section class="about">
        <div class="about-content container">
            <img class="ab1" src="Imagenes/ab1.png" alt="">
            <img class="ab2" src="Imagenes/ab2.png" alt="">
            <img class="ab3" src="Imagenes/ab3.png" alt="">

            <div class="about-img">
                <img src="Imagenes/glass.png" alt="">
            </div>
            <div class="about-txt">
                <h2>Nuestra misión y visión</h2>
                <p>
                    Misión: Nuestro plan de trabajo comienza con nuestra misión, que es perdurable y expresa nuestro propósito como compañía. 
                    Sirve como el patrón sobre el cual ponderamos nuestras acciones y decisiones.
                </p>
                <p>Visión: Nuestra visión actúa como el marco de nuestro plan de trabajo y guía cada uno de los aspectos de nuestro negocio 
                    mediante la descripción de lo que necesitamos lograr para continuar alcanzando un crecimiento sostenible y de calidad.</p> 
                <a href="https://journey.coca-cola.com/politicas/conoce-nuestra-mision-vision-y-valores" class="btn-2">+Información</a>

            </div>
        </div>
    </section>

    <section class="information">
        <div class="information-content container">
            <img class="in1" src="Imagenes/ab1.png" alt="">
            <img class="in2" src="Imagenes/ab2.png" alt="">
            <img class="in3" src="Imagenes/ab3.png" alt="">

            <h2>Coca-Cola Zero</h2>
            <p>
                Zero es una de las variantes no calóricas de Coca-Cola y es parte del compromiso de The Coca-Cola Company 
                para ofrecer más opciones de productos sin calorías que satisfagan las necesidades y deseos de las personas. 
                Es un refresco que tiene un gran sabor, de alta calidad, con cero calorías, cero azúcar y baja en sodio.
            </p>
        </div>
    </section>

    <main class="contact container">
        <div class="contact-table">
            <span>Ingredientes</span>
            <h3>Nutrimentos</h3>

            <table class="ingredients">
                <tr>
                    <th>Por 100ml</th>
                    <th>Valor %</th>
                    <th>Valor gr</th>
                </tr>
                <tr>
                    <td>Azúcar</td>
                    <td>0%</td>
                    <td>0gr</td>
                </tr>
                <tr>
                    <td>Grasas</td>
                    <td>0%</td>
                    <td>0gr</td>
                </tr>
                <tr>
                    <td>Grasas saturadas</td>
                    <td>0%</td>
                    <td>0gr</td>
                </tr>
                <tr>
                    <td>Hidratos de carbono</td>
                    <td>0%</td>
                    <td>0gr</td>
                </tr>
                <tr>
                    <td>Proteínas</td>
                    <td>0%</td>
                    <td>0gr</td>
                </tr>
            </table>
        </div class="form-content">
            <h2>¿Ya eres empleado? Inicia sesión</h2>
            <form method="post" action="login.php">
                <input class="campo" type="text" name="username" placeholder="Nombre" required>
                <input class="campo" type="text" name="numero" placeholder="Num. Empleado" required> 
                <input class="campo" type="password" name="password" placeholder="Contraseña" required>
                <input class="btn-2" type="submit" value="Enviar">
            </form>
        <div>
        </div>
    </main>
        <footer class="footer">
        <div class="container">
            <div class="footer-links">
                <div class="link-img">
                    <img src="Imagenes/logo.png" alt="">
                        <div class="socials-2">
                            <a href="https://www.instagram.com/cocacolamx/"><img src="Imagenes/r1.svg" alt=""></a>
                            <a href="https://www.youtube.com/channel/UCO02nrsyRS6bzxkxDbVhehQ"><img src="Imagenes/r2.svg" alt=""></a>
                            <a href="https://www.facebook.com/CocaColaMx/"><img src="Imagenes/r3.svg" alt=""></a>
                        </div>
                </div>
                    <div class="link">
                        <h3>Términos</h3>
                        <ul>
                            <li><a href="https://www.coca-colaentuhogar.com/terminos-y-condiciones">Términos y condiciones</a> </li>
                            <li><a href="https://www.coca-colaentuhogar.com/aviso-de-privacidad">Privacidad</a> </li>
                            <li><a href="https://journey.coca-cola.com/politicas">Políticas</a> </li>
                        </ul>
                    </div>

                    <div class="link">
                        <h3>Envios</h3>
                        <ul>
                            <li><a href="https://www.coca-colaentuhogar.com/politicas-de-envio">Política de envío</a> </li>
                            <li><a href="https://www.coca-colaentuhogar.com/pedido-por-telefono">Ciudades y servicios</a> </li>
                            <li><a href="https://journey.coca-cola.com/sustentabilidad">Sustentabilidad</a> </li>
                        </ul>
                    </div>

                    <div class="link">
                        <h3>Sala de prensa</h3>
                        <ul>
                            <li><a href="https://journey.coca-cola.com/sala-de-prensa">Sala</a> </li>
                            <li><a href="https://valsegura.com/trabaja-con-nosotros/">Empleo</a> </li>
                            <li><a href="https://www.coca-colaentuhogar.com/preguntas-frecuentes">Preguntas Frecuentes</a> </li>
                        </ul>
                    </div>

                    <div class="footer-copy">
                        <p>2023 Coca-Cola Company.</p>

                    </div>
            </div>
        </div> 
    </footer>
</body>
</html>
