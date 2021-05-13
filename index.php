<!DOCTYPE html>
<html>

<head>

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-ZYHH094T1S"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());

        gtag('config', 'G-ZYHH094T1S');
    </script>

    <?php
    $cookie_name = "cookie_cfo_octamed";
    $cookie_value = "asd9a876das7f89as6872ghihad87GHASG787sad8";
    setcookie($cookie_name, $cookie_value, time() + 3600, "/");

    header("Access-Control-Allow-Origin: http://191.252.191.11:666");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Allow-Methods: GET, POST");
    header("Access-Control-Allow-Headers: Content-Type, *");

    //$crpt = "Hello";
    //echo md5($str);

    ?>
    <title>EPI - Conselho Federal de Odontologia</title>
    <meta name="keywords" content=""/>
    <meta name="description" content=""/>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/font-awesome.min.css" rel="stylesheet">
    <link href="./css/templatemo_style.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/templatemo_misc.css">
    <link rel="stylesheet" href="./css/nivo-slider.css">
    <link rel="stylesheet" href="./css/slimbox2.css" type="text/css" media="screen"/>
    <link href='https://fonts.googleapis.com/css?family=Raleway:400,100,600' rel='stylesheet' type='text/css'>

    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/JavaScript" src="js/slimbox2.js"></script>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->

    <link rel="stylesheet" type="text/css" href="./css/ddsmoothmenu.css"/>
    <script type="text/javascript" src="./js/jquery.min.js"></script>
    <script type="text/javascript" src="./js/ddsmoothmenu.js"></script>

    <!--/***********************************************
  * Smooth Navigational Menu- (c) Dynamic Drive DHTML code library (www.dynamicdrive.com)
  * This notice MUST stay intact for legal use
  * Visit Dynamic Drive at http://www.dynamicdrive.com/ for full source code
  ***********************************************/
  -->
    <script type="text/javascript">
        ddsmoothmenu.init({
            mainmenuid: "templatemo_flicker", //menu DIV id
            orientation: 'h', //Horizontal or vertical menu: Set to "h" or "v"
            classname: 'ddsmoothmenu', //class added to menu's outer DIV
            //customtheme: ["#1c5a80", "#18374a"],
            contentsource: "markup" //"markup" or ["container_id", "path_to_menu_file"]
        })
    </script>
</head>

<body>
<header>
    <!-- start menu -->
    <div id="Bem_Vindo">
        <div class="templatemo_top">
            <div class="container templatemo_container">
                <div class="row">
                    <div class="col-sm-3 col-md-3">
                        <div class="logo">
                            <a href="#"><img src="images/LOGO CFO_CRO-14.png" alt="smoothy template mo"></a>
                        </div>
                    </div>
                    <div class="col-sm-9 col-md-9 templatemo_col9">
                        <div id="top-menu">
                            <nav class="mainMenu">
                                <ul class="nav">
                                    <li><a class="menu" href="#Bem_Vindo">BEM-VINDO</a></li>
                                    <li><a class="menu" href="#Como_Funciona">COMO FUNCIONA</a></li>
                                    <li><a class="menu" href="#Perguntas_Frequentes">PERGUNTAS FREQUENTES</a></li>
                                    <li><a class="menu" href="#Contato">CONTATO</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="clear"></div>
    <!-- end menu -->
    <div id="slider" class="nivoSlider templatemo_slider">
        <a href="#"><img src="images/banner_img-03.jpg" alt="slide 1"/></a>
        <!--	<a href="#"><img src="images/banner_img-04.jpg" alt="slide 2" /></a> -->
        <a href="#"><img src="images/banner_img-06.jpg" alt="slide 3"/></a>
    </div>
</header>

<div class="section6 templatemo_partner" id="templatemo_partners">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="col-lg-7">
                    <div class="row mb-5 mb-lg-0">
                        <div class="convenio">
                            <h2 class="mb-4 section-heading" style="color: #522f83;"><strong>BEM-VINDO</strong></h2>
                            <p class="mb-5" style="color: #522f83;">Seja bem-vindo (a) ao portal <b>“Campanha EPIs”</b>
                                do
                                Conselho Federal de Odontologia (CFO). </p>
                            <p class="mb-5" style="color: #522f83;">Neste espaço, os inscritos em situação ativa e
                                regular no Sistema
                                Conselhos têm acesso a <b>benefícios exclusivos</b> na aquisição
                                de luvas, máscaras cirúrgicas, jalecos descartáveis,
                                protetores faciais, entre outros Equipamentos de Proteção
                                Individual (EPIs), essenciais para o exercício da Odontologia.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5" id="formulario">
                    <form class="book-form" method="POST" action="./query.php">
                        <div class="row align-items-center">
                            <div class="mb-3 mb-md-4 col-md-12">
                                <select class="form-control" name="scro" required>
                                    <option value="">Selecione o CRO</option>
                                    <option value="AC">Acre</option>
                                    <option value="AL">Alagoas</option>
                                    <option value="AP">Amapá</option>
                                    <option value="AM">Amazonas</option>
                                    <option value="BA">Bahia</option>
                                    <option value="CE">Ceará</option>
                                    <option value="DF">Distrito Federal</option>
                                    <option value="ES">Espirito Santo</option>
                                    <option value="GO">Goiás</option>
                                    <option value="MA">Maranhão</option>
                                    <option value="MS">Mato Grosso do Sul</option>
                                    <option value="MT">Mato Grosso</option>
                                    <option value="MG">Minas Gerais</option>
                                    <option value="PA">Pará</option>
                                    <option value="PB">Paraíba</option>
                                    <option value="PR">Paraná</option>
                                    <option value="PE">Pernambuco</option>
                                    <option value="PI">Piauí</option>
                                    <option value="RJ">Rio de Janeiro</option>
                                    <option value="RN">Rio Grande do Norte</option>
                                    <option value="RS">Rio Grande do Sul</option>
                                    <option value="RO">Rondônia</option>
                                    <option value="RR">Roraima</option>
                                    <option value="SC">Santa Catarina</option>
                                    <option value="SP">São Paulo</option>
                                    <option value="SE">Sergipe</option>
                                    <option value="TO">Tocantins</option>
                                </select>
                            </div>
                            <div class="mb-3 mb-md-4 col-md-12">
                                <select class="form-control" name="id_categoria" required>
                                    <option value="">Selecione a Categoria</option>
                                    <option value="1">Cirurgião-Dentista</option>
                                    <option value="9">Auxiliar de Prótese Dentária</option>
                                    <option value="8">Auxiliar em saúde bucal</option>
                                    <option value="3">Técnico e Prótese Dentária</option>
                                    <option value="7">Técnico em saúde Bucal</option>
                                    <option value="2">Entidade Prestadora de Assistência Odontológica</option>
                                    <option value="4">Laboratório de Protese Dentária</option>
                                </select>
                            </div>
                            <div class="mb-3 mb-md-4 col-md-12">
                                <input type="number" required name="insc" class="form-control" maxlength="6"
                                       placeholder="Digite o número da inscrição" style="text-align: left;">
                            </div>

                            <tr valign="baseline">
                                <td>
                                    <div class="mb-3 mb-md-4 col-md-12">
                                        <input type="checkbox" name="emp_liq" id="cpf2" onchange="habilitarCPF()"/><span
                                                style="color: #000;"> Clique aqui para digitar seu CPF</span>
                                        <input type="text" required name="cpf_cnpj" id="cpf" class="form-control"
                                               maxlength="14" onkeydown="javascript: fMasc( this, mCPF );" disabled
                                               placeholder="Digite o número do CPF" style="text-align: left;">
                                    </div>
                                </td>
                                <td>
                                    <div class="mb-3 mb-md-4 col-md-12">
                                        <input type="checkbox" name="emp_liq" id="cnpj2"
                                               onchange="habilitarCNPJ()"/><span style="color: #000;"> Clique aqui para digitar seu CNPJ</span>
                                        <input type="text" required name="cpf_cnpj" id="cnpj" class="form-control"
                                               maxlength="18" disabled placeholder="Digite o número do CNPJ"
                                               style="text-align: left;">
                                    </div>
                                </td>
                            </tr>


                            <script>

                                // Configura Checkbox

                                function habilitarCPF() {
                                    if (document.getElementById('cpf2').checked) {
                                        document.getElementById('cpf').removeAttribute("disabled");
                                    } else {
                                        document.getElementById('cpf').setAttribute("disabled", "disabled");
                                    }
                                }

                                function habilitarCNPJ() {
                                    if (document.getElementById('cnpj2').checked) {
                                        document.getElementById('cnpj').removeAttribute("disabled");
                                    } else {
                                        document.getElementById('cnpj').setAttribute("disabled", "disabled");
                                    }
                                }

                                // Configura máscara para CPF_CNPJ

                                document.getElementById('cnpj').addEventListener('input', function (e) {
                                    var x = e.target.value.replace(/\D/g, '').match(/(\d{0,2})(\d{0,3})(\d{0,3})(\d{0,4})(\d{0,2})/);
                                    e.target.value = !x[2] ? x[1] : x[1] + '.' + x[2] + '.' + x[3] + '/' + x[4] + (x[5] ? '-' + x[5] : '');
                                });

                                function fMasc(objeto, mascara) {
                                    obj = objeto
                                    masc = mascara
                                    setTimeout("fMascEx()", 1)
                                }

                                function fMascEx() {
                                    obj.value = masc(obj.value)
                                }

                                function mCPF(cpf) {
                                    cpf = cpf.replace(/\D/g, "")
                                    cpf = cpf.replace(/(\d{3})(\d)/, "$1.$2")
                                    cpf = cpf.replace(/(\d{3})(\d)/, "$1.$2")
                                    cpf = cpf.replace(/(\d{3})(\d{1,2})$/, "$1-$2")
                                    return cpf
                                }
                            </script>

                            <div class="col-md-12">
                                <input type="submit" value="ACESSAR AGORA" class="btn btn-primary">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="clear"></div>
<div class="templatemo_reasonbg">
    <div class="row text-center justify-content-center mb-4">
    </div>
    <div class="row">
        <div class="mb-4 mb-lg-0 col-sm-6 col-md-6 col-lg-4">
            <div class="wrap-icon">
                <img src="images/epi_icones roxo-12.svg" alt="Image" class="img-fluid-3-01">
            </div>
        </div>
        <div class="mb-4 mb-lg-0 col-sm-6 col-md-6 col-lg-4">
            <div class="wrap-icon">
                <img src="images/ICONE_CONVENIO-13.svg" alt="Image" class="img-fluid-3-02">
            </div>
        </div>
        <div class="mb-4 mb-lg-0 col-sm-6 col-md-6 col-lg-4">
            <div class="wrap-icon">
                <img src="images/epi_icones roxo-14.svg" alt="Image" class="img-fluid-3-03">
            </div>
        </div>
    </div>
</div>


<div class="clear"></div>
<div class="templatemo_lightgrey_about" id="Como_Funciona">
    <div class="container">
        <h2 style="text-align: center; font-size: 230%; color: #522f83; opacity: 1;"><b>Como Funciona?</b></h2>
        <hr style="width: 15%;">
        </hr>
        <p style="text-align: center; margin-bottom: 50px; font-size: 155%; color: #522f83; font-weight: 500;">Para ter
            acesso aos benefícios exclusivos, o inscrito deverá seguir os passos abaixo:</p>
        <div class="col-xs-6 col-sm-6 col-md-3 templatemo_col12">
            <div class="item project-post">
                <div class="templatemo_about_box">
                    <div class="square_coner">
                        <span class="texts-a"><img src="./images/epi_icones-08.svg"></img></span>
                    </div>
                    ESTAR INSCRITO NO CONSELHO
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3 hover-box">
                    <div class="inner-hover-box">
                        <p>Estar inscrito no Sistema Conselhos em situação ativa e regular</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-6 col-sm-6 col-md-3 templatemo_col12">
            <div class="item project-post">
                <div class="templatemo_about_box">
                    <div class="square_coner">
                        <span class="texts-a"><img src="./images/epi_icones-10.svg"></img></span>
                    </div>
                    PREENCHER OS DADOS
                </div>
                <div class="col-xs-6 col-sm-6 col-md-3 hover-box">
                    <div class="inner-hover-box">
                        <p>Informar estado, categoria, número de inscrição, CPF e/ou CNPJ – e clicar em “acesse
                            agora”</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-6 col-sm-6 col-md-3 templatemo_col12 templatemo_margintop10">
            <div class="item project-post">
                <div class="templatemo_about_box">
                    <div class="square_coner">
                        <span class="texts-a"><img src="./images/epi_icones-09.svg"></img></span>
                    </div>
                    ACESSAR OS EPIs
                </div>
                <div class="col-xs-6 col-sm-6 col-md-3 hover-box">
                    <div class="inner-hover-box">
                        <p>Será disponibilizado o catálogo de EPIs, já com os descontos exclusivos para os inscritos no
                            sistema CFO/CROs.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-6 col-sm-6 col-md-3 templatemo_col12 templatemo_margintop10">
            <div class="item project-post">
                <div class="templatemo_about_box">
                    <div class="square_coner">
                        <span class="texts-a"><img src="./images/epi_icones-11.svg"></img></span>
                    </div>
                    TAXA DE ENTREGA
                </div>
                <div class="col-xs-6 col-sm-6 col-md-3 hover-box">
                    <div class="inner-hover-box">
                        <p>A depender da compra, o valor da taxa de entrega, <b>será "zerado"</b> na opção frete
                            convencional.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Our Blog Start-->
<div class="templatemo_blog" id="Perguntas_Frequentes">
    <div class="conjunto">
        <h2><b>Perguntas Frequentes</b></h2>
        <hr style="width: 15%;">
        </hr>
    </div>


    <div class="container" style="margin-bottom: 80px;">
        <div class="accordion mt-5" id="accordionExample">
            <div class="card">
                <div class="card-header" id="headingOne">
                    <h2 class="clearfix mb-0">
                        <span>O que é?</span>
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne"
                                aria-expanded="true" aria-controls="collapseOne"><i class="fa fa-plus-circle"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">
                    <div class="card-body">A Campanha EPIs é uma iniciativa do CFO pensada para facilitar o acesso de
                        Equipamentos de Proteção Individual (EPIs) à categoria com condições exclusivas. A ação é fruto
                        de chamamento público às empresas do segmento no Brasil.
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingTwo">
                    <h2 class="mb-0">
                        <span>Quem tem direito?</span>
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"><i
                                    class="fa fa-plus-circle"></i></button>
                    </h2>
                </div>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                    <div class="card-body">A Campanha EPIs é destinada aos inscritos no Sistema Conselhos e em situação
                        ativa e regular – Cirurgiões-Dentistas, Auxiliares e Técnicos em Saúde Bucal e em Prótese
                        Dentária, Entidades Prestadoras de Assistência Odontológica e Laboratórios de Prótese Dentária.
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingThree">
                    <h2 class="mb-0">
                        <span>Quais os benefícios disponíveis?</span>
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree"><i
                                    class="fa fa-plus-circle"></i></button>
                    </h2>
                </div>
                <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                    <div class="card-body">O principal objetivo é facilitar à categoria aquisições com condições
                        exclusivas de luvas, máscaras cirúrgicas, jalecos descartáveis, protetores faciais, entre outros
                        Equipamentos de Proteção Individual (EPIs). Pelo resultado do chamamento público, a empresa
                        conveniada deverá aplicar o desconto sobre o valor normal de todos os produtos de EPIs
                        oferecidos".
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingFour">
                    <h2 class="mb-0">
                        <span>Como acessar?</span>
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour"><i
                                    class="fa fa-plus-circle"></i></button>
                    </h2>
                </div>
                <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionExample">
                    <div class="card-body">Basta o inscrito no Sistema Conselhos de Odontologia preencher os dados
                        solicitados – estado, categoria, número de inscrição, CPF e/ou CNPJ – clicar em acessar agora e
                        selecionar os itens desejados. Pronto, depois disso o desconto será aplicado automaticamente na
                        finalização da compra.
                    </div>
                </div>
            </div>

            <!--  <div class="card">
                        <div class="card-header" id="headingSeven">
                            <h2 class="mb-0">
                                <span>Como usar o cupom de desconto?</span>
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven"><i class="fa fa-plus-circle"></i></button>
                            </h2>
                        </div>
                        <div id="collapseSeven" class="collapse" aria-labelledby="headingSeven" data-parent="#accordionExample">
                            <div class="card-body">O cupom é disponibilizado no início do acesso e precisa ser aplicado no ato da aquisição dos EPIs para validar o desconto exclusivo aos inscritos no Sistema Conselhos. Por isso, é importante salvar (anotar) a sequência de números e letras fornecida para facilitar a aplicação dos benefícios.</div>
                        </div>
            </div>
    -->
            <div class="card">
                <div class="card-header" id="headingFive">
                    <h2 class="mb-0">
                        <span>A aquisição incide taxa de entrega?</span>
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive"><i
                                    class="fa fa-plus-circle"></i></button>
                    </h2>
                </div>
                <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordionExample">
                    <div class="card-body">As condições especiais da Campanha também abrangem a taxa de entrega. A
                        depender do volume da compra de EPIs, na opção de frete convencional, essa taxa é zerada. Para
                        os demais fretes, Sedex e Sedex 10, a taxa será cobrada normalmente.
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingSix">
                    <h2 class="mb-0">
                        <span>A Campanha EPIs gerou algum custo ao CFO?</span>
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix"><i
                                    class="fa fa-plus-circle"></i></button>
                    </h2>
                </div>
                <div id="collapseSix" class="collapse" aria-labelledby="headingSix" data-parent="#accordionExample">
                    <div class="card-body">Não. Convênios ocorrem sem qualquer ônus financeiro ao Conselho Federal de
                        Odontologia ou repasse de valores entre as partes envolvidas, e obedecem ao firmado no
                        chamamento público
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Contact Start -->
<div class="templatemo_lightgrey" id="Contato">
    <div class="clear"></div>
    <div class="templatemo_paracenter">
        <h2 style="color: #522f83;">Qualquer dúvida, sugestão ou reclamação, entre em contato.
            Estamos aqui para te ajudar.</h2>
    </div>
    <div class="container">
        <div class="clear"></div>
        <div class="container">
            <div class="row">
                <div class="container">
                    <div class="row">
                        <div class="col-md-3">
                            <form role="form" action=./sendEmail.php method="POST" id="usrform">
                                <div class="form-group">
                                    <input name="nome" type="text" class="form-control" id="nome"
                                        required placeholder="Nome Completo" maxlength="30">
                                </div>
                                <div class="form-group">
                                    <input name="email" type="text" class="form-control" id="email" placeholder="E-mail"
                                         required maxlength="30">
                                </div>
                                <div class="form-group">
                                    <input name="assunto" type="text" class="form-control" id="assunto" required
                                           placeholder="Assunto" maxlength="40">
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-primary-1" name="BTEnvia">ENVIAR</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <div class="txtarea">
                                    <textarea form="usrform" name="mensagem" rows="10" class="form-control"
                                              id="mensagem" required style="font-weight: 300;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Contact End-->
<!--Footer Start-->

<footer class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-sm-3 col-md-3">
                <div class="logo-1">
                    <a href="https://website.cfo.org.br" target="_blank"><img src="images/LOGO CFO_CRO-14.png"
                                                                              alt=""></a>
                </div>
            </div>
            <div class="col-lg-8 ml-auto">
                <div class="row">
                    <div class="col-sm-3 col-md-3" style="margin-left: -20px;">
                        <h2 class="footer-heading mb-4">LOTE 2, QUADRA CA-07, LAGO NORTE, BRASÍLIA – DF, CEP:
                            71.503-507</h2>
                    </div>
                    <div class="col-sm-3 col-md-3" style="width: 30%; margin-left: 470px; margin-top: -92px;">
                        <h2 class="footer-heading mb-4">(61) 3033-4499 / 3033-4469 | campanhaepis@cfo.org.br</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!--Footer End-->

<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<!-- <script src="https://code.jquery.com/jquery.js"></script> -->
<script src="js/jquery-1.10.2.min.js"></script>
<script src="js/jquery.cookie.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.cycle2.min.js"></script>
<script src="js/jquery.cycle2.carousel.min.js"></script>
<script src="js/jquery.nivo.slider.pack.js"></script>
<script $.fn.cycle.defaults.autoSelector='.slideshow' ;></script>
<script type="text/javascript">
    $(function () {
        var default_view = 'grid';
        if ($.cookie('view') !== 'undefined') {
            $.cookie('view', default_view, {
                expires: 7,
                path: '/'
            });
        }

        function get_grid() {
            $('.list').removeClass('list-active');
            $('.grid').addClass('grid-active');
            $('.prod-cnt').animate({
                opacity: 0
            }, function () {
                $('.prod-cnt').removeClass('dbox-list');
                $('.prod-cnt').addClass('dbox');
                $('.prod-cnt').stop().animate({
                    opacity: 1
                });
            });
        }

        function get_list() {
            $('.grid').removeClass('grid-active');
            $('.list').addClass('list-active');
            $('.prod-cnt').animate({
                opacity: 0
            }, function () {
                $('.prod-cnt').removeClass('dbox');
                $('.prod-cnt').addClass('dbox-list');
                $('.prod-cnt').stop().animate({
                    opacity: 1
                });
            });
        }

        if ($.cookie('view') == 'list') {
            $('.grid').removeClass('grid-active');
            $('.list').addClass('list-active');
            $('.prod-cnt').animate({
                opacity: 0
            });
            $('.prod-cnt').removeClass('dbox');
            $('.prod-cnt').addClass('dbox-list');
            $('.prod-cnt').stop().animate({
                opacity: 1
            });
        }

        if ($.cookie('view') == 'grid') {
            $('.list').removeClass('list-active');
            $('.grid').addClass('grid-active');
            $('.prod-cnt').animate({
                opacity: 0
            });
            $('.prod-cnt').removeClass('dboxlist');
            $('.prod-cnt').addClass('dbox');
            $('.prod-cnt').stop().animate({
                opacity: 1
            });
        }
        $('#list').click(function () {
            $.cookie('view', 'list');
            get_list()
        });

        $('#grid').click(function () {
            $.cookie('view', 'grid');
            get_grid();
        });

        /* filter */
        $('.menuSwitch ul li').click(function () {
            var CategoryID = $(this).attr('category');
            $('.menuSwitch ul li').removeClass('cat-active');
            $(this).addClass('cat-active');

            $('.prod-cnt').each(function () {
                if (($(this).hasClass(CategoryID)) == false) {
                    $(this).css({
                        'display': 'none'
                    });
                }
                ;
            });
            $('.' + CategoryID).fadeIn();

        });
    });
</script>
<script src="js/jquery.singlePageNav.js"></script>

<script type="text/javascript">
    $(window).load(function () {
        $('#slider').nivoSlider({
            prevText: '',
            nextText: '',
            controlNav: false,
        });
    });
</script>
<script>
    $(document).ready(function () {

        // hide #back-top first
        $("#back-top").hide();

        // fade in #back-top
        $(function () {
            $(window).scroll(function () {
                if ($(this).scrollTop() > 100) {
                    $('#back-top').fadeIn();
                } else {
                    $('#back-top').fadeOut();
                }
            });

            // scroll body to 0px on click
            $('#back-top a').click(function () {
                $('body,html').animate({
                    scrollTop: 0
                }, 800);
                return false;
            });
        });

    });
</script>
<script type="text/javascript">
    function toggle_visibility(id) {
        var e = document.getElementById(id);
        if (e.style.display == 'block') {
            e.style.display = 'none';
            $('#togg').text('show footer');
        } else {
            e.style.display = 'block';
            $('#togg').text('hide footer');
        }
    }

    //-->
</script>

<script type="text/javascript">
    $(function () {
        $('a[href*=#]:not([href=#])').click(function () {
            if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
                var target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                if (target.length) {
                    $('html,body').animate({
                        scrollTop: target.offset().top
                    }, 1000);
                    return false;
                }
            }
        });
    });
</script>
<script type="text/javascript" src="./js/stickUp.min.js"></script>
<script type="text/javascript">
    //initiating jQuery
    jQuery(function ($) {
        $(document).ready(function () {
            //enabling stickUp on the '.navbar-wrapper' class
            $('.mWrapper').stickUp();
        });
    });
</script>
<script>
    $('a.menu').click(function () {
        $('a.menu').removeClass("active");
        $(this).addClass("active");
    });
</script>
<!--scroll to specific id when click on menu-->

<!-- Começa script do acordeon -->

<script>
    $(document).ready(function () {
        // Add minus icon for collapse element which is open by default
        $(".collapse.show").each(function () {
            $(this).siblings(".card-header").find(".btn i").addClass("fa-minus-circle").removeClass("fa-plus-circle");
        });

        // Toggle plus minus icon on show hide of collapse element
        $(".collapse").on('show.bs.collapse', function () {
            $(this).parent().find(".card-header .btn i").removeClass("fa-plus-circle").addClass("fa-minus-circle");
        }).on('hide.bs.collapse', function () {
            $(this).parent().find(".card-header .btn i").removeClass("fa-minus-circle").addClass("fa-plus-circle");
        });
    });
</script>

<script>
    // Cache selectors
    var lastId,
        topMenu = $("#top-menu"),
        topMenuHeight = topMenu.outerHeight() + 15,
        // All list items
        menuItems = topMenu.find("a"),
        // Anchors corresponding to menu items
        scrollItems = menuItems.map(function () {
            var item = $($(this).attr("href"));
            if (item.length) {
                return item;
            }
        });

    // Bind click handler to menu items
    // so we can get a fancy scroll animation
    menuItems.click(function (e) {
        var href = $(this).attr("href"),
            offsetTop = href === "#" ? 0 : $(href).offset().top - topMenuHeight + 1;
        $('html, body').stop().animate({
            scrollTop: offsetTop
        }, 300);
        e.preventDefault();
    });

    // Bind to scroll
    $(window).scroll(function () {
        // Get container scroll position
        var fromTop = $(this).scrollTop() + topMenuHeight;

        // Get id of current scroll item
        var cur = scrollItems.map(function () {
            if ($(this).offset().top < fromTop) return this;
        }); // Get the id of the current element cur=cur[cur.length-1]; var
        id = cur && cur.length ? cur[0].id : "";
        if (lastId !== id) {
            lastId = id; // Set/remove active class menuItems
            parent().removeClass("active").end().filter("[href=#" + id + "]").parent().addClass("active");
        }
    });
</script>
</body>

</html>