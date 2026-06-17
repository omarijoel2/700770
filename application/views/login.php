<?php $this->load->view('common/head')?>

<body>
    <div id="main_container">
        <div id="header">
            
            <div id="logo"></div>

            <div id="menu">
                <ul>
                    <!-- class="current"  -->
                    <li><a id="dashboard" href="<?=site_url()?>" title="">Home-Paybill 700770</a></li>

                </ul>
            </div>

        </div>

        <div id="main_content">

            <div id="login">
                <html>

                <head>
                    <title>Login</title>
                </head>

                <body>
                    <div>
                        <fieldset>
                            <legend>
                                <h2> Login Please</h2>
                            </legend>
                            <?php echo validation_errors('<div class="alert danger"><span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>',"</div>"); ?>

                    <?php if(!empty($errors)) { echo '<div class="alert danger"><span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>'.$errors."</div>";} ?>
                            <form action="<?=site_url('auth/login')?>" method="post" id="login_form" autocomplete="off">
                                <table>
                                    <tr>
                                        <td>Username:</td>
                                        <td> <input type="text" name="username"  value="<?=set_value('username')?>"size="20" placeholder="Username"> </td>
                                    </tr>
                                    <tr>
                                        <td>Password:</td>
                                        <td><input type="password" name="password" size="20" placeholder="Password">
                                        </td>
                                    </tr>

                                    <tr>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td><INPUT type="reset" value="Clear"></td>
                                        <td><input type="submit" value="Log In"></td>
                                    </tr>
                                </table>
                            </form>
                        </fieldset>
                    </div>
                </body>

                </html>

            </div>

            <div style=" clear:both;"></div>
        </div>
        <?php $this->load->view('common/footer') ?>