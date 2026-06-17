<?php $this->load->view('common/head')?>

<body>
    <div id="main_container">
        <div id="header">
            
            <div id="logo"></div>
            <div id="menu">
                <ul>
                    <li><a href="<?=site_url()?>" title="">Home-Paybill 700770</a></li>

                    <li>
                        <a href="<?=site_url('participants/check_date')?>">Currently participated</a>
                    </li>
                    <li>
                        <a class="current" href="<?=site_url('winners/check_date')?>">Select a winner</a>
                    </li>
                    <li>
                        <a href="view_winners_date.php">Winners</a>
                    </li>
                    <div class="dropdown">
                        <button class="dropbtn">Keywords &#9660;
                        </button>

                        <div class="dropdown-content">
                            <a href="<?=site_url('keywords/create')?>">Add Keyword</a>
                            <a href="<?=site_url('keywords')?>">All Keywords</a>
                        </div>
                    </div>

                    <div class="dropdown">
                        <button class="dropbtn">Users &#9660;
                        </button>

                        <div class="dropdown-content">
                            <a href="<?=site_url('users/create')?>">Add User</a>
                            <a href="<?=site_url('user')?>">All Users</a>
                        </div>
                    </div>
                    <div class="dropdown">
                        <button class="dropbtn">User Groups &#9660;
                        </button>

                        <div class="dropdown-content">
                            <a href="<?=site_url('groups/create')?>">Add Group</a>
                            <a href="<?=site_url('groups')?>">All Groups</a>
                        </div>
                    </div>


                    <div class="dropdown">
                        <button class="dropbtn user">Joel Omari &#9660;
                        </button>

                        <div class="dropdown-content profile">
                            <a href="<?=site_url('users/profile')?>">Profile</a>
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
                        <h2>Select a Winner</h2>
                    </legend>
                    <!--<form method="post" action="">-->
                    <form method="post" action="<?=base_url('winner/select')?>">
                        <table>
                            <tr>
                                <td>Select Station:</td>
                                <td><select name="keyword">
                                        <option value="coro">coro</option>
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
                                        <option value="Jaloch">Jaloch</option>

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
                                <td><input type="submit" value="Select Winner"></td>
                            </tr>
                        </table>
                </fieldset>
                </form>
            </div>
            <div id="footer">
                <div class="copyright">
                    A product of RoamTech Solutions &copy; 2022 All Rights Reserved.</div>

            </div>
        </div>
        <!--end of main container-->
</body>

</html>