<?php $this->load->view('common/head')?>

<body>
    <div id="main_container">
        <div id="header">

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
                    <div class="dropdown">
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
                    <div class="dropdown ">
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
                    <?php endif;?>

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
                        <h2>Who participated in a date</h2>
                    </legend>
                    <?php echo validation_errors('<div class="alert danger"><span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>',"</div>"); ?>

                    <?php if(!empty($errors)) { echo '<div class="alert danger"><span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>'.$errors."</div>";} ?>

                    <form method="post" action="<?=site_url('participants/index')?>" autocomplete="off">
                        <table>
                            <tr>
                                <td>Select Station:</td>
                                <td><select name="keyword">
                                        <option value="">Select Keyword</option>
                                        <?php foreach ($userkeywords_data as $k => $v):?>
                                        <option value="<?=$v['name']?>"><?=$v['name']?></option>
                                        <?php endforeach ?>
                                        <!-- <option value="coro">coro</option>
                                        <option value="kameme">kameme</option>
                                        <option value="Gukena">Gukena</option>
                                        <option value="maisha">maisha</option>
                                        <option value="kitwek">kitwek</option>
                                        <option value="jambo">jambo</option>
                                        <option value="KBC">KBC</option>
                                        <option value="Mayienga">Mayienga</option>
                                        <option value="Milele">Milele</option>
                                        <option value="minto">minto</option>
                                        <option value="county">county</option>
                                        <option value="mwatu">mwatu</option>
                                        <option value="stake">stake</option>
                                        <option value="Japesa">Japesa</option>
                                        <option value="NM">NM</option>
                                        <option value="Emoo">Emoo</option>
                                        <option value="NRG">NRG</option>
                                        <option value="Wambeca">Wambeca</option>
                                        <option value="Mbeca">Mbeca</option>
                                        <option value="Kig">Kig</option>
                                        <option value="Mugi">Mugi</option>
                                        <option value="kass">kass</option>
                                        <option value="JAMOKO">JAMOKO</option>
                                        <option value="baribari">baribari</option>
                                        <option value="West">West</option>
                                        <option value="Mumbo">Mumbo</option>
                                        <option value="Lubao">Lubao</option>
                                        <option value="Taach">Taach</option>
                                        <option value="KTV">KTV</option>
                                        <option value="KFM">KFM</option>
                                        <option value="Kamba">Kamba</option>
                                        <option value="Getembe">Getembe</option>
                                        <option value="Jaloch">Jaloch</option> -->

                                    </select> </td>
                            </tr>
                            <tr>
                                <td>Date</td>
                                <td><input type="text" id="datepicker" name="datepicker" /></td>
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
                                <td><input type="submit" value="View participant"></td>
                            </tr>
                        </table>
                </fieldset>
                </form>
            </div>
            <?php $this->load->view('common/footer') ?>