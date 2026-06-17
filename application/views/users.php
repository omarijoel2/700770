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
        <div id="main_content_table">
            <div>
                <fieldset>
                    <legend>
                        <h2>All Users</h2>
                    </legend>
                    <!-- <div class="alert success">
                        <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                        <strong>Danger!</strong> Indicates a dangerous or potentially negative action.
                    </div> -->
                    <?php echo validation_errors('<div class="alert danger"><span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>',"</div>"); ?>

                    <?php if(!empty($errors)) { echo '<div class="alert danger"><span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>'.$errors."</div>";} ?>
                    <?php if($this->session->flashdata('success')): ?>
                    <div class="alert success">
                        <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                        <?php echo $this->session->flashdata('success'); ?>
                    </div>
                    <?php elseif($this->session->flashdata('error')): ?>
                    <div class="alert danger">
                        <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                    <?php endif; ?>
                    <div style="overflow-x:auto;">
                        <table border="1" id="" class="ttable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Group</th>
                                    <th>Status</th>
                                    <?php if (in_array('updateUser', $user_permission) || in_array('deleteUser', $user_permission)|| in_array('assignKeywords', $user_permission) ): ?>
                                    <th>Action</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($user_data): ?>
                                <?php $i=0; ?>
                                <?php foreach ($user_data as $k => $v): ?>
                                <?php $i=$i+1; ?>
                                <tr style="text:">
                                    <td class="tdata"><?php echo $i; ?></td>
                                    <td class="tdata"><?php echo $v['user_info']['username']; ?></td>
                                    <td class="tdata">
                                        <?php echo $v['user_info']['firstname'] .' '. $v['user_info']['lastname']; ?>
                                    </td>
                                    <td class="tdata"><?php echo $v['user_info']['mobile']; ?></td>
                                    <td class="tdata"><?php echo $v['user_group']['name']; ?></td>
                                    <td class="tdata"><?php echo $v['user_info']['status']; ?></td>
                                    <?php if (in_array('updateUser', $user_permission) || in_array('deleteUser', $user_permission)|| in_array('assignKeywords', $user_permission) ): ?>

                                    <td class="tdata">
                                        <?php if (in_array('updateUser', $user_permission)):?>
                                        <a class="button-link warning"
                                            href="<?php echo site_url('users/edit/'.$v['user_info']['user_id']) ?>">Edit
                                            User</a>
                                        <?php endif; ?>
                                        <?php if (in_array('assignKeywords', $user_permission)):?>
                                        <a class="button-link info"
                                            href="<?php echo site_url('users/keywords/'.$v['user_info']['user_id']) ?>">Assign
                                            Keywords</a>
                                        <?php endif; ?>
                                        <?php if (in_array('deleteUser', $user_permission)):?>
                                        <a class="button-link danger"
                                            href="<?php echo site_url('users/delete/'.$v['user_info']['user_id']) ?>">Delete
                                            User</a>
                                        <?php endif; ?>

                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </fieldset>
            </div>
        </div>
        <?php $this->load->view('common/footer') ?>