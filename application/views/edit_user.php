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
                        <h2>Edit User</h2>
                    </legend>
                    <?php echo validation_errors('<div class="alert danger"><span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>', "</div>"); ?>

                    <?php if (!empty($errors)) {
    echo '<div class="alert danger"><span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>'.$errors."</div>";
} ?>
                    <form role="form" action="<?php base_url('users/create') ?>" method="post" autocomplete="off">
                        <table>
                            <tr>
                                <td>Group:</td>
                                <td>
                                    <select id="groups" name="groups">
                                        <option value="">Select Group</option>
                                        <?php foreach ($group_data as $k => $v): ?>
                                        <option value="<?php echo $v['usergroup_id'] ?>" <?php if ($user_group['usergroup_id'] == $v['usergroup_id']) {
    echo 'selected';
} ?>>
                                            <?php echo $v['name'] ?></option>
                                        <?php endforeach ?>
                                    </select><small style="color:red;">*required</small>
                                </td>
                            </tr>
                            <tr>
                                <td>User status:</td>
                                <td>
                                    <?php
$status = array('active'=>"Active",'inactive'=>"Inactive");
                                    ?>
                                    <select id="status" name="status">
                                        <?php if ($user_data['status'] == $status['active']) {
                                        echo '<option value="">Select Status</option>';
                                        echo '<option value="Active" selected>Active</option>';
                                        echo '<option value="Inactive">Inactive</option>';
                                    }else if($user_data['status'] == $status['inactive']){
                                        echo '<option value="">Select Status</option>';
                                        echo '<option value="Active">Active</option>';
                                        echo '<option value="Inactive" selected>Inactive</option>';
                                    }else{
                                        echo '<option value="" selected>Select Status</option>';
                                        echo '<option value="Active">Active</option>';
                                        echo '<option value="Inactive" >Inactive</option>';
                                    } ?>


                                    </select><small style="color:red;">*required</small>
                                </td>
                            </tr>
                            <tr>
                                <td>Username:</td>
                                <td>
                                    <input type="text" id="username" name="username" placeholder="Username"
                                        value="<?=$user_data['username']?>" autocomplete="off"><small
                                        style="color:red;">*required</small>
                                </td>
                            </tr>
                            <tr>
                                <td>First name:</td>
                                <td>
                                    <input type="text" id="fname" name="fname" placeholder="First name"
                                        value="<?=$user_data['firstname']?>" autocomplete="off"><small
                                        style="color:red;">*required</small>
                                </td>
                            </tr>
                            <tr>
                                <td>Last name:</td>
                                <td>
                                    <input type="text" id="lname" name="lname" placeholder="Last name"
                                        value="<?=$user_data['lastname']?>" autocomplete="off">
                                </td>
                            </tr>
                            <tr>
                                <td>Phone number:</td>
                                <td>
                                    <input type="text" id="mobile" name="mobile" placeholder="Phone number"
                                        value="<?=$user_data['mobile']?>" autocomplete="off">
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Password:</td>
                                <td>
                                    <input type="password" id="password" name="password" placeholder="Password"
                                        autocomplete="off">
                                </td>
                            </tr>
                            <tr>
                                <td>Confirm password:</td>
                                <td>
                                    <input type="password" id="cpassword" name="cpassword"
                                        placeholder="Confirm Password" autocomplete="off">
                                </td>
                            </tr>
                        </table>


                        <br><br>
                        <table>
                            <tr>
                                <td><a href="<?php echo site_url('users') ?>" class="btn btn-warning">Go Back</a></td>
                                <td><button type="submit" class="btn btn-primary">Update user</button></td>
                            </tr>
                        </table>


                        <!-- /.end permissions -->
                    </form>
                </fieldset>
            </div>
            <?php $this->load->view('common/footer') ?>