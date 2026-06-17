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
                    <div class="dropdown current">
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
                        <h2>Create Group</h2>
                    </legend>
                    <?php echo validation_errors('<div class="alert danger"><span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>', "</div>"); ?>

                    <?php if (!empty($errors)) {
    echo '<div class="alert danger"><span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>'.$errors."</div>";
} ?>
                    <form role="form" action="<?php base_url('groups/create') ?>" method="post" autocomplete="off">
                        <table>
                            <tr>
                                <td>Group Name</td>
                                <td>
                                    <input type="text" id="group_name" name="group_name" placeholder="Enter group name"
                                        value="<?=set_value('group_name')?>">
                                </td>
                            </tr>
                        </table>
                        <br><br>
                        <table>
                            <tr>
                                <th>Premission:</th>
                                <th></th>
                                <th>Create</th>
                                <th>Update</th>
                                <th>View</th>
                                <th>Delete</th>
                                <th>Assign Keywords</th>
                            </tr>
                            <!-- Users -->
                            <tr>
                                <td></td>
                                <td>Users:</td>
                                <td><input type="checkbox" name="permission[]" id="permission" value="createUser"
                                        class="minimal"></td>
                                <td><input type="checkbox" name="permission[]" id="permission" value="updateUser"
                                        class="minimal"></td>
                                <td><input type="checkbox" name="permission[]" id="permission" value="viewUser"
                                        class="minimal"></td>
                                <td><input type="checkbox" name="permission[]" id="permission" value="deleteUser"
                                        class="minimal"></td>
                                <td><input type="checkbox" name="permission[]" id="permission" value="assignKeywords"
                                        class="minimal"></td>
                            </tr>

                        </table>
                        <table>
                            <tr>
                                <th>Premission:</th>
                                <th></th>
                                <th>Create</th>
                                <th>Update</th>
                                <th>View</th>
                                <th>Delete</th>
                                <!-- <th>Assign Keywords</th> -->
                            </tr>
                            <tr>
                                <td></td>
                                <td>Profile</td>
                                <td>-</td>
                                <td>-</td>
                                <td><input type="checkbox" name="permission[]" id="permission" class="minimal"
                                        value="viewProfile"></td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>Groups</td>
                                <td><input type="checkbox" name="permission[]" id="permission" class="minimal"
                                        value="createGroup"></td>
                                <td><input type="checkbox" name="permission[]" id="permission" class="minimal"
                                        value="updateGroup"></td>
                                <td><input type="checkbox" name="permission[]" id="permission" class="minimal"
                                        value="viewGroup"></td>
                                <td><input type="checkbox" name="permission[]" id="permission" class="minimal"
                                        value="deleteGroup"></td>

                            </tr>
                            <tr>
                                <td></td>
                                <td>Keywords</td>
                                <td><input type="checkbox" name="permission[]" id="permission" class="minimal"
                                        value="createKeyword"></td>
                                <td><input type="checkbox" name="permission[]" id="permission" class="minimal"
                                        value="updateKeyword"></td>
                                <td><input type="checkbox" name="permission[]" id="permission" class="minimal"
                                        value="viewKeyword"></td>
                                <td><input type="checkbox" name="permission[]" id="permission" class="minimal"
                                        value="deleteKeyword"></td>

                            </tr>
                            <tr>
                                <td></td>
                                <td>Participants</td>
                                <td>-</td>
                                <td>-</td>
                                <td><input type="checkbox" name="permission[]" id="permission" class="minimal"
                                        value="viewParticipant"></td>
                                <td>-</td>

                            </tr>

                        </table>
                        <table>
                            <tr>
                                <th>Premission:</th>
                                <th></th>
                                <th>Select Winner</th>
                                <th>View Winners</th>
                            </tr>
                            <!-- Users -->
                            <tr>
                                <td></td>
                                <td>Winners:</td>
                                <td><input type="checkbox" name="permission[]" id="permission" class="minimal"
                                        value="createWinner"></td>
                                <td><input type="checkbox" name="permission[]" id="permission" class="minimal"
                                        value="viewWinner"></td>
                            </tr>

                        </table>

                        <br><br>
                        <table>
                            <tr>
                                <td><a href="<?php echo site_url('groups') ?>" class="btn btn-warning">Go Back</a></td>
                                <td><button type="submit" class="btn btn-primary">Create Group</button></td>
                            </tr>
                        </table>


                        <!-- /.end permissions -->
                    </form>
                </fieldset>
            </div>
            <?php $this->load->view('common/footer') ?>