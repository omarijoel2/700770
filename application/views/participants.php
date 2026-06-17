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
        <div id="main_content_table" style="overflow-x:auto;">
            <table border="1" class="ttable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th><strong>Trans ID</strong></th>
                        <th><strong>Phone</strong></th>
                        <th><strong>F Name</strong></th>
                        <th><strong>M Name</strong></th>
                        <th><strong>Amount</strong></th>
                        <th><strong>Paybill</strong></th>
                        <th><strong>Account</strong></th>
                        <th><strong>Date</strong></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($participants_data): ?>
                    <?php $i=0; ?>
                    <?php foreach ($participants_data as $k => $v): ?>
                    <?php $i=$i+1; ?>
                    <tr>
                        <td class="tdata"><?php echo $i; ?></td>
                        <td class="tdata"><?php echo $v['TransID']; ?></td>
                        <td class="tdata"><?php echo $v['MSISDN']; ?></td>
                        <td class="tdata"><?php echo $v['FirstName']; ?></td>
                        <td class="tdata"><?php echo $v['MiddleName']; ?></td>
                        <td class="tdata"><?php echo $v['TransAmount']; ?></td>
                        <td class="tdata"><?php echo $v['BusinessShortCode']; ?></td>
                        <td class="tdata"><?php echo $v['BillRefNumber']; ?></td>
                        <td class="tdata"><?php echo $v['TransTime']; ?></td>

                    </tr>
                    <?php endforeach ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php $this->load->view('common/footer') ?>