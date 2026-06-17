<?php $this->load->view('common/head')?>

<body>
    <div id="main_container">
        <div id="header">
            <!-- <div id="logo"><a href="index.php"><img src="images/talash-logo.png" height="45%" width="35%" alt="" title="" border="0"></a></div>         -->
            <div id="logo"></div>
            <div id="menu">
                <ul>
                    <li><a href="<?=site_url()?>" title="">Home-Paybill 700770</a></li>
                    <?php if ($user_permission): ?>

                    <?php if (in_array('viewParticipant', $user_permission) || in_array('createWinner', $user_permission) || in_array('viewWinner', $user_permission)): ?>
                    <div class="dropdown">
                        <button class="dropbtn">Participants &#9660;
                        </button>

                        <div class="dropdown-content">
                            <?php if(in_array('viewParticipant', $user_permission)): ?>
                            <a href="<?=site_url('participants/check_date')?>">Currently participated</a>
                            <?php endif; ?>

                            <?php if (in_array('createWinner', $user_permission)): ?>
                            <a href="<?=site_url('winners/create')?>">Select a winner</a>
                            <?php endif; ?>
                            <?php if (in_array('viewWinner', $user_permission)): ?>
                            <a href="<?=site_url('winners/check_date')?>">View Winners</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (in_array('createKeyword', $user_permission) || in_array('updateKeyword', $user_permission) || in_array('viewKeyword', $user_permission) || in_array('deleteKeyword', $user_permission)): ?>
                    <div class="dropdown">
                        <button class="dropbtn">Keywords &#9660;
                        </button>

                        <div class="dropdown-content">
                            <?php if (in_array('createKeyword', $user_permission)): ?>
                            <a href="<?=site_url('keywords/create')?>">Add Keyword</a>
                            <?php endif; ?>
                            <?php if (in_array('viewKeyword', $user_permission)): ?>
                            <a href="<?=site_url('keywords')?>">All Keywords</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if (in_array('createUser', $user_permission) || in_array('updateUser', $user_permission) || in_array('viewUser', $user_permission) || in_array('deleteUser', $user_permission) || in_array('assignKeywords', $user_permission)): ?>
                    <div class="dropdown current">
                        <button class="dropbtn">Users &#9660;
                        </button>

                        <div class="dropdown-content">
                            <?php if (in_array('createUser', $user_permission)): ?>
                            <a href="<?=site_url('users/create')?>">Add User</a>
                            <?php endif; ?>

                            <?php if (in_array('viewUser', $user_permission)): ?>
                            <a href="<?=site_url('users')?>">All Users</a>
                            <?php endif;?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (in_array('createGroup', $user_permission) || in_array('updateGroup', $user_permission) || in_array('viewGroup', $user_permission) || in_array('deleteGroup', $user_permission) ): ?>
                    <div class="dropdown">
                        <button class="dropbtn">User Groups &#9660;
                        </button>

                        <div class="dropdown-content">
                            <?php if (in_array('createGroup', $user_permission)): ?>
                            <a href="<?=site_url('groups/create')?>">Add Group</a>
                            <?php endif; ?>
                            <?php if (in_array('viewGroup', $user_permission)): ?>
                            <a href="<?=site_url('groups')?>">All Groups</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php endif; ?>
                    <div class="dropdown">
                        <button class="dropbtn user"><?=$userdata_name?> &#9660;
                        </button>

                        <div class="dropdown-content profile">
                            <?php if (in_array('viewProfile', $user_permission)): ?>
                            <a href="<?=site_url('users/profile')?>">Profile</a>
                            <?php endif; ?>
                            <a href="<?=site_url('auth/logout')?>">Log out</a>
                        </div>
                    </div>

                </ul>
            </div>

        </div>
        <div id="main_content">
            <div id="right_content_add">
                <fieldset>
                    <legend>
                        <h2> Assign keywords to <b>"<?=$user_data['username']?>"</b> </h2>
                    </legend>
                    <?php echo validation_errors('<div class="alert danger"><span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>', "</div>"); ?>

                    <?php if (!empty($errors)) {
    echo '<div class="alert danger"><span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>'.$errors."</div>";
} ?>
                    <form role="form" action="<?php base_url('users/create') ?>" method="post" autocomplete="off">
                        <style>
                        select {
                            width: 150px;
                            margin: 10px;
                        }

                        select:focus {
                            min-width: 150px;
                            width: auto;
                        }
                        </style>
                        <div class="alert info">
                            <strong>Keywords are re-assigned everytime you update. To select multiple keywords: press
                                CTRL as you click on the keyword that you want. </strong>
                        </div>
                        <table>

                            <tr>
                                <td>Already Assigned Keywords:</td>
                                <td>
                                    <?php
                                     $j=0;
                                     ?>
                                    <select styel="border:1px soolid black;" name='keywords_available[]' multiple size=6
                                        width="20" disabled>
                                        <?php
                                    foreach ($userkeywords_data as $k => $v) {
                                        ?>
                                        <option value="">
                                            <?=$v["name"]." (".$v['status'].")"; ?></option>
                                        <?php
$j++;
                                    }
                                    
                                    ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Keywords:</td>
                                <td>
                                    <select name='keywords[]' multiple size=6 width="20">
                                        <?php
                                    $i=0;

                                    foreach ($keyword_data as $k => $v) {
                                        ?>
                                        <option value="<?=$v['keyword_info']["keyword_id"]; ?>">
                                            <?=$v['keyword_info']["name"]." (".$v['keyword_info']['status'].")"; ?>
                                        </option>
                                        <?php
$i++;
                                    }
                                    
                                    ?>
                                    </select>

                                </td>
                            </tr>

                        </table>


                        <br><br>
                        <table>
                            <tr>
                                <td><a href="<?php echo site_url('users') ?>" class="btn btn-warning">Go Back</a></td>
                                <td><button type="submit" class="btn btn-primary">Assign Keywords</button></td>
                            </tr>
                        </table>


                        <!-- /.end permissions -->
                    </form>
                </fieldset>
            </div>
            <?php $this->load->view('common/footer') ?>