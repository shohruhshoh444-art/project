<?php
use yii\helpers\Url; // URL yasash uchun kerak

/* @var $this yii\web\View */
$this->title = 'Admin Panel';
?>
<div class="site-index">

    <div class="jumbotron text-center" style="background: #fff; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); padding: 30px; margin-bottom: 30px;">
        <h1 style="color: #28a745; font-weight: 700;">Welcome, Admin!</h1>
        <p class="lead">You can monitor system statistics in the Klean dashboard.</p>
        <p><a class="btn btn-lg" style="background: #ffc107; color: #000; border-radius: 25px; font-weight: bold; padding: 10px 30px;" 
              href="<?= Url::to(['post/create']) ?>">Add new post</a></p>
    </div>

    <div class="body-content">
        <div class="row">
            <div class="col-lg-3 col-xs-6">
                <div class="small-box" style="background: #28a745; color: #fff; border-radius: 10px;">
                    <div class="inner">
                        <h3>150</h3>
                        <p>Users</p>
                    </div>
                    <div class="icon"><i class="fa fa-users" style="color: rgba(255,255,255,0.3);"></i></div>
                    <a href="<?= Url::to(['user/index']) ?>" class="small-box-footer" style="background: rgba(0,0,0,0.1); border-radius: 0 0 10px 10px;">
                        All <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Posts -->
            <div class="col-lg-3 col-xs-6">
                <div class="small-box" style="background: #ffc107; color: #000; border-radius: 10px;">
                    <div class="inner">
                        <h3>44</h3>
                        <p>Posts</p>
                    </div>
                    <div class="icon"><i class="fa fa-file-text" style="color: rgba(0,0,0,0.1);"></i></div>
                    <a href="<?= Url::to(['post/index']) ?>" class="small-box-footer" style="background: rgba(0,0,0,0.05); border-radius: 0 0 10px 10px;">
                        All <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Comments -->
            <div class="col-lg-3 col-xs-6">
                <div class="small-box" style="background: #1e7e34; color: #fff; border-radius: 10px;">
                    <div class="inner">
                        <h3>12</h3>
                        <p>Comments</p>
                    </div>
                    <div class="icon"><i class="fa fa-envelope" style="color: rgba(255,255,255,0.3);"></i></div>
                    <a href="<?= Url::to(['comment/index']) ?>" class="small-box-footer" style="background: rgba(0,0,0,0.1); border-radius: 0 0 10px 10px;">
                        View <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Settings -->
            <div class="col-lg-3 col-xs-6">
                <div class="small-box" style="background: #343a40; color: #fff; border-radius: 10px;">
                    <div class="inner">
                        <h3><i class="fa fa-cog"></i></h3>
                        <p>Settings</p>
                    </div>
                    <div class="icon"><i class="fa fa-sliders" style="color: rgba(255,255,255,0.3);"></i></div>
                    <a href="<?= Url::to(['category/index']) ?>" class="small-box-footer" style="background: rgba(0,0,0,0.1); border-radius: 0 0 10px 10px;">
                        Edit <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
