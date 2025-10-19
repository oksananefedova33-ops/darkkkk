<?php
$chatt = new Chat();

$chats = $chatt->getChatsUser($_SESSION['user_id']);

if (!isset($_GET['id'])) {
    $lastchat = $chats[0]['id'] ?? 0;

    if (!$lastchat && $_GET['id'] != -1) {
        ?>
        <section class="container mx-auto py-8 px-4 bg-color2">
            <div class="container mx-auto py-8 px-4" style="    padding: 40px;">
                <?php echo translate("You don't have any chats, contact the seller or another user to make the chat appear"); ?><br><br>
            </div>
        </section>
        <?php
        return false;
    }
    if (!isset($_GET['id'])) $_GET['id'] = $lastchat;
}

if (!$chatt->isUserInChat($_SESSION['user_id'], $_GET['id']) && $_GET['id'] != -1) {
    echo translate("error");
    return false;
}

$chat = $chatt->getChat($_GET['id']);
$users = new User();
$user = $users->getUser($_SESSION['user_id']);
$MYDATA = $user;
$messages = json_decode($user['messages'], true);
$messages[$chat['id']] = 0;
$users->setMessages($user['id'], json_encode($messages));

$peer_name = "";
if ($chat['store_id'] && $chat['user_id1'] == $_SESSION['user_id']) {
    $store = new Store();
    $store = $store->getStore($chat['store_id']);
    $peer_name = $store['name'];
} else if ($chat['user_id1'] == $_SESSION['user_id']) {
    $users = new User();
    $user = $users->getUser($chat['user_id2']);
    $peer_name = $user['username'];
} else if ($chat['user_id2'] == $_SESSION['user_id']) {
    $users = new User();
    $user = $users->getUser($chat['user_id1']);
    $peer_name = $user['username'];
}

function timeAgo($dateTime) {
    $time = strtotime($dateTime);
    $month_name = array(
        1 => translate('January'),
        2 => translate('February'),
        3 => translate('March'),
        4 => translate('April'),
        5 => translate('May'),
        6 => translate('June'),
        7 => translate('July'),
        8 => translate('August'),
        9 => translate('September'),
        10 => translate('October'),
        11 => translate('November'),
        12 => translate('December')
    );

    $month = $month_name[date('n', $time)];
    $day = date('j', $time);
    $year = date('Y', $time);
    $hour = date('G', $time);
    $min = date('i', $time);
    $date = $day . ' ' . $month . ' ' . $year . ' ' . $hour . ':' . $min; // Удалено "г. в"
    $dif = time() - $time;

    if ($dif < 60) {
        return $dif . " " . translate("sec. ago");
    } elseif ($dif < 3600) {
        return round($dif / 60) . " " . translate("min. ago");
    } elseif ($dif < 86400) {
        return round($dif / 3600) . " " . translate("hour(s) ago");
    } elseif ($dif <= 432000) {
        return round($dif / 86400) . " " . translate("day(s) ago");
    } else {
        return translate("on") . " " . date('Y-m-d', time() - $dif); // Если старше 5 дней
    }
}

?>

<link rel="stylesheet" href="/static/styles/chat.css">


<style>/*! CSS Used from: http://localhost:8000/static/styles/tailwind.css */


.cursor-pointer {
    cursor: pointer;
}

@media (min-width: 1000px) {
  .\32 xl\:w-\[calc\(100\%-308px\)\] {
    width: calc(100% - 360px);
  }
}
.hiddenss {
    display: none !important;
}


.text-xs {
    font-size: 0.75rem;
}
.ml-3 {
    margin-left: 0.75rem;
}
.text-gray-600 {
    --text-opacity: 1;
    color: #718096;
    color: rgba(113, 128, 150, var(--text-opacity));
}
.text-gray-600 {
    font-weight: 300;
}
::-webkit-scrollbar {
    width: 10px;
}
::-webkit-scrollbar-thumb {
    background-color: #3c3b3b;
    border-radius: 8px;
}
/*! CSS Used from: Embedded */
:focus {
    outline: none !important;
}
/*! CSS Used from: Embedded */
.lx {
    display: flex;
}
.nz {
    height: 1.25rem;
}
.sb {
    width: 1.25rem;
}
.yz {
    align-items: center;
}

</style>


<style>
.baseHtml p{margin-bottom:1em;}
textarea{-webkit-appearance:none!important;}
textarea.textCtrl:focus{box-shadow:0 0 0px 2px #262e34;}
.textCtrl{font-size:13px;background-color:rgb(45, 45, 45);padding:0 10px;border:0 none black;border-radius:6px;line-height:30px;outline:none;box-sizing:border-box;height:30px;}
textarea.textCtrl{word-wrap:break-word;line-height:normal;padding:6px 10px;height:auto;resize:vertical;}
.messageText{font-size:13px;line-height:1.462;word-break:break-word;}
.Tooltip{outline:0;}
.fl_l{float:left;}
.fl_r{float:right;}
.bold{font-weight:700;}

.conversationTemplatesBox{width:230px;z-index:15000;cursor:default;}
.conversationTemplatesBox .noConversationTemplates{margin:10px 0 0;}
.conversationTemplatesBox .templateList{max-height:250px;overflow-y:auto;margin:0 -15px -10px;}
.conversationTemplatesBox .templateList::-webkit-scrollbar{width:0;}
.conversationTemplatesBox .header{margin-bottom:8px;}
.simpleRedactor .aboveRedactorBox{display:none;margin:0 56px 12px;position:relative;overflow:hidden;}
.conversationContainer .simpleRedactor .aboveRedactorBox .Cancel:hover{cursor:pointer;color:rgb(214, 214, 214);}
.conversationContainer .simpleRedactor .MessageReplyBox .Content{clear:both;}
.conversationContainer .simpleRedactor .MessageReplyBox .Title{font-weight:600;color:rgb(0, 186, 120);margin-bottom:2px;}
.conversationContainer .simpleRedactor .MessageReplyBox .Cancel{position:absolute;right:0;}
.conversationContainer .simpleRedactor .MessageReplyBox .Content{float:left;color:rgb(148, 148, 148);}
.conversationContainer .simpleRedactor .aboveRedactorBox .Cancel{color:rgb(148, 148, 148);font-size:16px;}
.imDialog #QuickReply{width:100%;position:absolute;bottom:0;box-sizing:border-box;}
.imDialog #QuickReply:not(.is-error){min-height:67px;}
@media (max-width:480px){
.Responsive .simpleRedactor .aboveRedactorBox{padding:5px 15px 8px;max-height:80px;margin:0;border-bottom:1px solid rgb(45, 45, 45);}
.Responsive .simpleRedactor .MessageReplyBox .Cancel{right:15px;}
.Responsive .imDialog #QuickReply{min-height:41px;}
}
.LolzteamEditorSimple.fr-box.fr-basic.fr-top .fr-wrapper{border-top:1px solid rgb(54,54,54);}
.fr-element,.fr-element:focus{outline:0 solid transparent;}
.fr-view.fr-element-scroll-visible{overflow-x:visible!important;}
@media (max-width: 500px){
.fr-view.fr-element-scroll-visible p{margin-right:14px;line-height:24px;}
}
.fr-box.fr-basic{border-radius:10px;-moz-border-radius:10px;-webkit-border-radius:10px;-moz-background-clip:padding;-webkit-background-clip:padding-box;background-clip:padding-box;}
.fr-box.fr-basic .fr-element{font-family:sans-serif;color:#414141;font-size:14px;line-height:1.6;padding:20px;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;overflow-x:auto;min-height:60px;text-align:left;}
.fr-element{background:transparent;position:relative;z-index:2;-webkit-user-select:auto;}
.fr-wrapper{position:relative;z-index:1;}
.fr-wrapper::after{clear:both;display:block;content:"";height:0;}
.fr-wrapper .fr-placeholder{position:absolute;font-size:14px;color:#AAA;font-family:sans-serif;z-index:1;display:none;top:0;left:0;right:0;overflow:hidden;}
.fr-wrapper.show-placeholder .fr-placeholder{display:block;white-space:nowrap;text-overflow:ellipsis;}
.fr-wrapper ::selection{background:rgba(181, 214, 253, 0.8);_filter:progid:DXImageTransform.Microsoft.gradient(startColorstr=#CCB5D6FD,endColorstr=#CCB5D6FD);color:#000;}
.fr-box.fr-basic .fr-wrapper{background:#FFF;border:1px solid #CCC;border-bottom-color:#efefef;top:0;left:0;}
.fr-box.fr-basic.fr-top .fr-wrapper{border-top:0;}
.fr-toolbar .fr-command.fr-btn{background:transparent;color:#333;-moz-outline:0;outline:none;border:0;line-height:1;cursor:pointer;text-align:left;margin:4px 2px;padding:0;-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-ms-transition:all 0.5s;-o-transition:all 0.5s;border-radius:4px;-moz-border-radius:4px;-webkit-border-radius:4px;-moz-background-clip:padding;-webkit-background-clip:padding-box;background-clip:padding-box;z-index:2;position:relative;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;text-decoration:none;user-select:none;-o-user-select:none;-moz-user-select:none;-khtml-user-select:none;-webkit-user-select:none;-ms-user-select:none;float:left;height:40px;}
.fr-toolbar .fr-command.fr-btn i,.fr-toolbar .fr-command.fr-btn svg{display:block;text-align:center;float:none;margin:8px 7px;width:24px;}
.fr-toolbar .fr-command.fr-btn svg.fr-svg{height:24px;}
.fr-toolbar .fr-command.fr-btn svg path{-webkit-transition:all 0.5s;-moz-transition:all 0.5s;-ms-transition:all 0.5s;-o-transition:all 0.5s;fill:#333;}
.fr-toolbar .fr-command.fr-btn span.fr-sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0, 0, 0, 0);border:0;}
.fr-toolbar .fr-command.fr-btn span{font-size:14px;display:block;line-height:17px;min-width:30px;float:left;text-overflow:ellipsis;overflow:hidden;white-space:nowrap;height:17px;font-weight:bold;padding:0 4px;}
.fr-toolbar .fr-command.fr-btn.fr-dropdown i,.fr-toolbar .fr-command.fr-btn.fr-dropdown span{margin-left:3px;margin-right:11px;}
.fr-toolbar .fr-command.fr-btn.fr-dropdown:after{position:absolute;width:0;height:0;border-left:4px solid transparent;border-right:4px solid transparent;border-top:4px solid #333;right:2px;top:18px;-webkit-transition:all 0.3s;-moz-transition:all 0.3s;-ms-transition:all 0.3s;-o-transition:all 0.3s;content:"";}
.fr-toolbar .fr-command.fr-btn.fr-disabled{color:#bdbdbd;cursor:default;-webkit-opacity:0.3;-moz-opacity:0.3;opacity:0.3;-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";}
.fr-toolbar .fr-command.fr-btn.fr-disabled::after{border-top-color:#bdbdbd;}
.fr-desktop .fr-command:hover,.fr-desktop .fr-command:focus{outline:0;color:#333;}
.fr-desktop .fr-command:hover:not(.fr-table-cell),.fr-desktop .fr-command:focus:not(.fr-table-cell){background:#ebebeb;}
.fr-desktop .fr-command:hover::after,.fr-desktop .fr-command:focus::after{border-top-color:#333;}
.fr-desktop .fr-command:active{color:#333;background:#d6d6d6;}
.fr-desktop .fr-command.fr-disabled:hover,.fr-desktop .fr-command.fr-disabled:focus{background:transparent;}
.fr-command.fr-btn+.fr-dropdown-menu{background:#FFF;display:inline-block;position:absolute;right:auto;bottom:auto;height:auto;z-index:4;border-radius:4px;-moz-border-radius:4px;-webkit-border-radius:4px;-moz-background-clip:padding;-webkit-background-clip:padding-box;background-clip:padding-box;-webkit-overflow-scrolling:touch;overflow:hidden;zoom:1;-webkit-box-shadow:0 3px 1px -2px rgba(0, 0, 0, 0.2), 0 2px 2px 0 rgba(0, 0, 0, 0.14), 0 1px 5px 0 rgba(0, 0, 0, 0.12);-moz-box-shadow:0 3px 1px -2px rgba(0, 0, 0, 0.2), 0 2px 2px 0 rgba(0, 0, 0, 0.14), 0 1px 5px 0 rgba(0, 0, 0, 0.12);box-shadow:0 3px 1px -2px rgba(0, 0, 0, 0.2), 0 2px 2px 0 rgba(0, 0, 0, 0.14), 0 1px 5px 0 rgba(0, 0, 0, 0.12);}
.fr-command.fr-btn+.fr-dropdown-menu .fr-dropdown-wrapper{padding:0;margin:auto;display:inline-block;text-align:left;position:relative;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;-webkit-transition:height 0.3s;-moz-transition:height 0.3s;-ms-transition:height 0.3s;-o-transition:height 0.3s;margin-top:0;float:left;height:0;margin-top:0!important;}
.fr-toolbar{color:#222;background:#FFF;position:relative;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;user-select:none;-o-user-select:none;-moz-user-select:none;-khtml-user-select:none;-webkit-user-select:none;-ms-user-select:none;border-radius:2px;-moz-border-radius:2px;-webkit-border-radius:2px;-moz-background-clip:padding;-webkit-background-clip:padding-box;background-clip:padding-box;text-align:left;border:1px solid #CCC;text-rendering:optimizelegibility;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;line-height:1.2;padding-bottom:0;-webkit-transition:padding-bottom 0.5s;-moz-transition:padding-bottom 0.5s;-ms-transition:padding-bottom 0.5s;-o-transition:padding-bottom 0.5s;}
.fr-toolbar::after{clear:both;display:block;content:"";height:0;}
.fr-toolbar::after{height:0;}
.fr-toolbar .fr-newline{clear:both;display:block;content:"";margin-left:9px;margin-right:9px;background:#efefef;height:1px;-webkit-transition:height 0.5s;-moz-transition:height 0.5s;-ms-transition:height 0.5s;-o-transition:height 0.5s;}
.fr-toolbar .fr-float-right{float:right;}
.fr-toolbar .fr-float-left{float:left;}
.fr-toolbar .fr-more-toolbar{float:left;border-radius:0;-moz-border-radius:0;-webkit-border-radius:0;-moz-background-clip:padding;-webkit-background-clip:padding-box;background-clip:padding-box;background-color:#f5f5f5;-webkit-transition:height 0.5s;-moz-transition:height 0.5s;-ms-transition:height 0.5s;-o-transition:height 0.5s;height:0;overflow:hidden;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;width:100%;}
.fr-toolbar .fr-btn-grp{display:inline-block;margin:0 17px 0 12px;}
@media (max-width: 768px){
.fr-toolbar .fr-btn-grp{margin:0 7px 0 6px;}
}
.fr-toolbar.fr-top{top:0;border-bottom:0;border-radius:10px 10px 0 0;-moz-border-radius:10px 10px 0 0;-webkit-border-radius:10px 10px 0 0;-moz-background-clip:padding;-webkit-background-clip:padding-box;background-clip:padding-box;}
.fr-second-toolbar{border:1px solid #CCC;border-top:0;background:#FFF;line-height:1.4;border-radius:0 0 10px 10px;-moz-border-radius:0 0 10px 10px;-webkit-border-radius:0 0 10px 10px;-moz-background-clip:padding;-webkit-background-clip:padding-box;background-clip:padding-box;}
.fr-second-toolbar::after{clear:both;display:block;content:"";height:0;}
.fr-second-toolbar:empty{min-height:calc(10px);position:relative;margin-top:calc(-1px);z-index:2;}
.fr-box{position:relative;}
span.fr-sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0, 0, 0, 0);border:0;}
.position-relative{position:relative!important;}
.fr-view{word-wrap:break-word;}
.fr-box.fr-basic .fr-wrapper,.fr-toolbar.fr-top{background:rgb(39, 39, 39);border:1px solid rgb(45, 45, 45);border-radius:0;}
.fr-box.fr-basic .fr-element{color:rgb(214, 214, 214);font-size:13px;padding:10px;}
.fr-box.fr-basic .fr-element p{margin-bottom:0;}
.fr-toolbar .fr-newline{display:none;}
.fr-toolbar .fr-btn-grp{margin:0;}
.fr-toolbar .fr-command.fr-btn{align-items:center;border-radius:0px;color:rgb(214, 214, 214);font-size:16px;margin:0;padding-top:3px;padding-bottom:3px;}
.fr-toolbar .fr-command.fr-btn i{font-weight:500;}
.fr-toolbar .fr-command.fr-btn.fr-dropdown i{margin-left:6px;margin-right:6px;}
.fr-toolbar .fr-command.fr-btn:hover,.fr-toolbar .fr-command.fr-btn:focus,.fr-toolbar .fr-command.fr-btn.fr-dropdown:hover,.fr-toolbar .fr-command.fr-btn.fr-dropdown:focus,.fr-desktop .fr-command:hover:not(.fr-table-cell),.fr-desktop .fr-command:focus:not(.fr-table-cell){background:rgb(45, 45, 45);}
.fr-command i{align-self:center;font-size:17px;}
.fr-dropdown:after{display:none;}
.fr-toolbar .fr-command.fr-btn.fr-dropdown i{margin-left:6px;margin-right:6px;}
.fr-second-toolbar{display:none;}
.fr-toolbar .fr-more-toolbar{background-color:#333;}
.fr-box.fr-basic .fr-element,.fr-wrapper .fr-placeholder{font-family:inherit!important;}
.fr-command.fr-btn+.fr-dropdown-menu{background:none;}
body .fr-desktop .fr-command:active{color:rgb(214, 214, 214);background:rgb(45, 45, 45);}
.fr-toolbar .fr-command.fr-btn svg path{fill:currentColor;-webkit-transition:none .25s ease;transition:none .25s ease;}
.fr-toolbar .fr-command.fr-btn svg.fr-svg{margin:0px 7px;}
#QuickReply .defEditor{min-height:43px;}
.simpleRedactor .LolzteamEditorSimple{margin:0 56px;}
.simpleRedactor .lzt-fe-se-sendMessageButton::before{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24'%3E%3Cpath fill='rgb(140,140,140)' d='M4.7 15.8c-.7 1.9-1.1 3.2-1.3 3.9-.6 2.4-1 2.9 1.1 1.8 2.1-1.1 12-6.7 14.3-7.9 2.9-1.6 2.9-1.5-.2-3.2-2.3-1.4-12.2-6.8-14-7.9s-1.7-.6-1.2 1.8c.2.8.6 2.1 1.3 3.9.5 1.3 1.6 2.3 3 2.5l5.8 1.1c.1 0 .1.1.1.1s0 .1-.1.1l-5.8 1.1c-1.3.4-2.5 1.3-3 2.7z'/%3E%3C/svg%3E");background-size:100%;background-repeat:no-repeat;content:'';width:24px;height:24px;display:inline-block;vertical-align:middle;}
.simpleRedactor .lzt-fe-se-sendMessageButton{border:0;background:0;height:65px;width:56px;line-height:65px;text-align:center;vertical-align:middle;outline:0;cursor:pointer;}
#QuickReply{width:100%;}
.simpleRedactor{position:relative;padding:12px 0;background:rgb(255, 255, 255);}
.simpleRedactor .sendMessageContainer{top:2px;right:0px;position:absolute;}
.simpleRedactor .sendMessageContainer:hover .lzt-fe-se-sendMessageButton::before{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24'%3E%3Cpath fill='rgb(214, 214, 214)' d='M4.7 15.8c-.7 1.9-1.1 3.2-1.3 3.9-.6 2.4-1 2.9 1.1 1.8 2.1-1.1 12-6.7 14.3-7.9 2.9-1.6 2.9-1.5-.2-3.2-2.3-1.4-12.2-6.8-14-7.9s-1.7-.6-1.2 1.8c.2.8.6 2.1 1.3 3.9.5 1.3 1.6 2.3 3 2.5l5.8 1.1c.1 0 .1.1.1.1s0 .1-.1.1l-5.8 1.1c-1.3.4-2.5 1.3-3 2.7z'/%3E%3C/svg%3E");}
.simpleRedactor .fr-box{zoom:1;}
.simpleRedactor .fr-box:after{content:'.';display:block;height:0;clear:both;visibility:hidden;}
.simpleRedactor .fr-box{border-radius:10px;}
.simpleRedactor .defEditor .fr-box .fr-wrapper{border:1px solid rgb(54, 54, 54);border-radius:10px;min-height:41px;}
@media (max-width: 480px){
.simpleRedactor .defEditor .fr-box .fr-wrapper{border-radius:0px;}
}
.simpleRedactor .fr-toolbar{border:1px solid rgb(54, 54, 54);border-bottom:0;border-radius:10px 10px 0px 0px;overflow:hidden;}
.simpleRedactor .fr-box.fr-basic .fr-element{min-height:41px;}
.fr-wrapper{-ms-overflow-style:none;scrollbar-width:none;}
.fr-wrapper::-webkit-scrollbar{width:0;height:0;}
.simpleRedactor .fr-element{margin:0 130px 0 0;}
.simpleRedactor .fr-toolbar [id^=xfInsertImage-]{display:none;}
body .simpleRedactor textarea.textCtrl,.simpleRedactor #ctrl_message_html{width:100%;width:-moz-available;width:-webkit-fill-available;width:fill-available;display:block;}
@media (max-device-width:480px){
.Responsive #QuickReply{padding:0;}
.Responsive #QuickReply .LolzteamEditorSimple{margin:0;}
.Responsive #QuickReply .sendMessageContainer{z-index:1;}
.Responsive #QuickReply .lzt-fe-se-sendMessageButton{height:44px;line-height:0;width:50px;}
.Responsive #QuickReply .defEditor .fr-box .fr-wrapper{border:0;}
.Responsive #QuickReply .fr-toolbar{border:0;}
.Responsive #Conversations #QuickReply .fr-element{margin:0 130px 0 0;}
.Responsive .simpleRedactor .fr-toolbar [id^=xfInsertImage-]{display:block;}
}
@media (max-width: 480px){
.Responsive .simpleRedactor .fr-element{margin:0 110px 0 0;}
}



.simpleRedactor .lzt-fe-se-sendMessageButton.sending::before {
    display:none !important;
}
.sending svg {
    display: inline-block !important;
}

.countnew {
display: inline-block;
  float: right;
  bottom: 9px;
  position: absolute;
  right: 19px;
  font-size: 12px;
  background: gray;
  border-radius: 50%;
  width: 20px;
  height: 20px;
  line-height: 20px;
  text-align: center;
  color: white;
}


.deleteMessage {
    position: absolute;
    color: #a75b5b;
    right: 10px;
    display: none;
    z-index: 999;

    bottom: 9px;
    cursor: pointer;
}

.\32 xl\:w-\[300px\] {
  margin: 0 !important;
}
@media (min-width: 1000px) {
  .\32 xl\:w-\[300px\] {
    width: 350px;
  }
}
@media(min-width:650px) {
    .lg\:text-center {
        text-align: center;
    }
}
.chat_listss.chat_listss-open {
    display: block !important;
}
@media(max-width: 650px) {
    .chat_listss {
        display:none;
    }
}
</style>
<div class="contentcont bg-white border-solid border-[1px] border-border rounded-md w-full">

<div class="px-[16px] py-[15px]">
<div class="flex items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md h-[38px] py-1">
    <a class="text-abacus text-sm font-bold px-2 py3 flex items-center" href="/">
        <i class="gg-home"></i>
    </a>

    <i class="gg-chevron-right text-abacus opacity-30"></i>

    <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="/"><?php echo translate("Home"); ?></a>

    <i class="gg-chevron-right text-abacus opacity-30"></i>
    <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="/?r=chat"><?php echo translate("Chats"); ?></a>
</div>


        </div>
    <div class="content mx-auto px-[16px] py-[15px] flex flex-wrap gap-2">



        <div id="d" class="w-full 2xl:w-[300px] flex flex-col items-center justify-start mx-2 border-solid border-[1px] border-border rounded-md hover:!border-abacus2 chat_listss" >

<div class=" ng-scope p-2 w-full ">
                        
                        <h1 class="text-[13px] font-bold pl-[10px] m-0 uppercase flex items-center justify-start 2xl:justify-center bg-abacus text-white rounded-md border-none py-2 mb-1">
                            <?php echo translate('All chats'); ?>
                        </h1>


                        
                        <div data-v-68fed3d9="" class="" style="max-height: 970px;overflow: auto;">
                        
                                        <?php
                                        
                                        $usermessages = $MYDATA['messages'];
                                        if(strlen($MYDATA['messages']) < 3) {
                                            $usermessages = array();
                                        } else {
                                            $usermessages = json_decode($MYDATA['messages'], true);
                                        }
                                       // print_r($usermessages );
                                        foreach ($chats as $c) {
                                            $avatar = "";
                                            $username = "";
                                            $lastmessage = ""; 
                                            $lastmessage = $chatt->getLastMessage($c["id"]);
                                            if($c['store_id']) {
                                                $store = new Store();
                                                $store = $store->getStore($c['store_id']);
                                                if($store['owner_id'] == $_SESSION['user_id']) {
                                                    $avatar = "/uploads/avatars/".$c['avatar1'];
                                                    $username = $c['username1'];
                                                } else {
                                                    $avatar = "/uploads/logos/".$store['logo'];
                                                    $username = $store['name'];
                                                }
                                            } else {
                                                if($c['user_id1'] == $_SESSION['user_id']) {
                                                    $avatar = "/uploads/avatars/".$c['avatar1'];
                                                    $username = $c['username1'];
                                                } else {
                                                    $avatar = "/uploads/avatars/".$c['avatar2'];
                                                    $username = $c['username2'];
                                                }
                                            }

                                            if($c['id'] == -1) {
                                                if(!$username && $lastmessage['sender'] == 0) {
                                                    $username = translate("Admin");
                                                } else {
                                                    $username = $users->getUser($lastmessage['sender']);
                                                    $username = $username['username'];
                                                }

                                                $avatar = "/uploads/avatars/default_user.png";
                                            }

                                            ?>
                                            <div data-v-68fed3d9="" style="cursor:pointer !important" class="pm_c <?php if($_GET['id'] == $c['id']) echo "active"?>" onclick="location = '/?r=chat&id=<?php echo $c['id']?>'">
                                                <span data-v-68fed3d9="" style="cursor:pointer !important" class="pm_c_leave ng-scope"><a data-v-68fed3d9="" class="text-muted"></a></span>
                                                <span data-v-68fed3d9="" style="cursor:pointer !important" class="pm_c_date text-muted ng-binding updateDate" data-date="<?php echo $c['last_message_date']?>"><?php echo timeAgo($c['last_message_date'])?></span>
                                                <a href="#" class="cover avatar" style="background-image: url('<?php echo $avatar?>');<?php if($c['id'] == -1) {echo "background-blend-mode: screen; background-color: #ff4d00;";}?>"></a>

                                                <div data-v-68fed3d9="" style="cursor:pointer !important" class="pm_c_cont">
                                                    <div data-v-68fed3d9="" class="title over ng-binding">
                                                        <?php echo htmlspecialchars($c['subject'])?>
                                                    </div>
                                                    <div data-v-68fed3d9="" style="cursor:pointer !important" class="pm_c_cont_foo text-muted over ng-binding">
                                                        <?php echo $username?>: <?php echo htmlspecialchars($lastmessage['message']);?>
                                                    </div>
                                                    <?php

                                                    if(isset($usermessages[$c['id']])) {
                                                        if($usermessages[$c['id']] > 0) {
                                                            echo '<div class="countnew">'.$usermessages[$c['id']].'</div>';
                                                        }
                                                    }
                                                    
                                                    ?>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                        
                                    

                        </div>
                    </div>
            <!-- search quick -->
        </div>

        <div class="w-full 2xl:w-[calc(100%-308px)] 6xl:w-[2600px] 7xl:w-[calc(100%-308px)] mx-auto" style="">

        

            <div class="bg-white border-solid border-[1px] border-border rounded-md hover:!border-abacus2 mx-auto my-0 !w-full h-[fit-content]">
<div id="content" class="jsOnly ng-scope">
    <div id="chat" class="wrp bg-white shadow-lg" style="border-radius:10px;padding:unset;max-width: unset">
        <div>
            <div class="pm_structure">
                <div class="pm_content box">
                    
                    <div ng-view="" class="pm_main ng-scope">
                        <div class="pm_dialog__top ng-scope">
                            <h1 class="text-[13px] font-bold pl-[10px] m-0 uppercase flex items-center justify-start 2xl:justify-center bg-abacus text-white rounded-md border-none py-2 mb-1">
                            <button class="pm_side__btn"><i class="icon-arrow-left"></i></button>
                            
                                    <span class="ng-binding ng-scope text-white lg:text-center "><?php echo $chat['subject']?><br><small><?php echo $peer_name?></small></span>
                                    
                            
                            
                         </h1>

                            
                        </div>
                        <div ng-transclude="" id="pm_dialog" class="pm_dialog nano ng-scope has-scrollbar vb vb-invisible" style="height: 460px; position: relative; overflow: hidden;">
    <div 
        id="w"
        tabindex="0"
        class="nano-content ng-scope vb-content"
        style="right: -17px; display: block; overflow: hidden scroll; height: 100%; width: calc(100% + 17px);"
    >
        <ul data-v-3f2d659c="" class="pm_dialog__list">
            <?php
            include($_SERVER['DOCUMENT_ROOT'].'/cities.php');
            $messages = $chatt->getChatMessages($chat['id']);
            foreach ($messages as $message) {
                
                $class = "";

                if($message['sender'] == $_SESSION['user_id']) {
                    $class = 'pm_mine';
                } else {
                    $class = 'pm_yours';
                }
                if($message['sender'] == -1) {
                    $class = 'system';
                    $message['username'] = "SYSTEM";
                    $orders = new Order();
                    $id = explode(":", $message["message"]);
                    $id = $id[1];

                    $order = $orders->getOrder($id);
                    if(!$order) continue;
                    
                    $product = json_decode($order['product'],true);
                    $store = json_decode($order['store'],true);
                    $offer = json_decode($order['offer'],true);

                    $puser = new User();
                    $puser = $puser->getUser($order['user_id']);
                    $units[1] = translate("g");  // grams
                    $units[2] = translate("mg"); // milligrams
                    $units[3] = translate("ml"); // milliliters
                    $units[4] = translate("pcs"); // pieces

                    $message['message'] = $puser['username'] . " " . translate("paid for the item") . " <b>" . $product['name'] . "</b> " . translate("for") . " <b>" . $product['price'] . " USD</b><br>
    " . translate("Location") . ": <b>" . $cities[$product['city']] . "</b><br>
    " . translate("Quantity") . ": <b>" . $product['quantity'] . " " . $units[$product['unit']] . "</b><br><br>".translate("Note or Shipping Address").": <b>" . $order['address'] . "</b>";
                }

                $message['avatar'] = "/uploads/avatars/".$message['avatar'];
                
                if($message['sender'] == 0) {
                    $message['avatar'] = "/static/logo_meduza.png";
                    $message['username'] = "<span style='color: #ff0000;font-weight: 700;text-shadow: 0 0 4px red;'>" . translate("Admin") . "</span>";
                }

                $answertext = "";
                if($message['answerUserId'] != -1) {
                    $message_user_answer = $message['answerUsername'];
                    $answertext = '<div style="font-size" 14px">
                                <i class="icon-quote-right" style="color: gray"></i> <span style="color: gray">'.translate('Reply to user').' <b>'.$message_user_answer.'</b></span>    
                            </div>';
                }

                $message['message'] = preg_replace('/photo:([^ ]+)/', '<br><br><img src="/uploads/messages/$1">', $message['message']);

                ?>
                <li  class="<?php echo $class;?> message" style="font-size:14px" data-sender="<?php echo $message['sender']?>" data-message-id="<?php echo $message['id']?>">
                    <a href="?r=user&id=<?php echo $message['sender']?>" target="_blank" class="cover avatar" style="background-image: url('<?php echo $message['avatar']?>');"></a>
                    <div class="pm_item_line">
                    
                        <div class="pm_item">
                            <div class="deleteMessage" data-message-id="<?php echo $message['id']?>"><i class="icon-close"></i></div>
                            <?php echo $answertext?>
                            <div class="pm_item__text ng-binding"><?php echo $message['message']?></div>
                            <div class="pm_item__foot">
                                <span class="ng-binding"><?php echo $message['username']?></span> <span data-v-3f2d659c="" class="ng-binding updateDate" data-date='<?php echo $message['datetime']?>'><?php echo timeAgo($message['datetime'])?></span>
                            </div>
                        </div>
                    </div>
                </li>
                <?php
            }
            ?>
        </ul>
    </div>
    <div class="vb-dragger" style="position: absolute; height: 0px; top: 0px;"><div class="vb-dragger-styler"></div></div>
</div>

                        <div class="form_message ng-scope" style="padding:unset">
                            <form id="f" class="blendedEditor simpleRedactor">

                                <div class="defEditor">
                                    <textarea name="message_html shadow-lg" style="background-color: white; padding-top: 15px; padding-bottom: 4px; height: 50px;" id="message" class="textCtrl MessageEditor LolzteamEditorSimple SubmitOnEnter" style="height: 36px;" placeholder="<?php echo translate('Write a reply...'); ?>"></textarea>

                                    <div class="sendMessageContainer">
                                        <button type="submit" class="lzt-fe-se-sendMessageButton" accesskey="s">
                                            <svg style="margin-top: -3px; display: none;" class="animate-spin inline -ml-1 mr-1 h-4 w-4 text-white" id="send1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="lx yz">
                                    <label style="font-weight: 400;margin-left: 56px;margin-top: 4px" for="file-upload" class="cursor-pointer flex items-center space-x-2 text-xs">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="nz sb">
                                            <path fill-rule="evenodd" d="M15.621 4.379a3 3 0 00-4.242 0l-7 7a3 3 0 004.241 4.243h.001l.497-.5a.75.75 0 011.064 1.057l-.498.501-.002.002a4.5 4.5 0 01-6.364-6.364l7-7a4.5 4.5 0 016.368 6.36l-3.455 3.553A2.625 2.625 0 119.52 9.52l3.45-3.451a.75.75 0 111.061 1.06l-3.45 3.451a1.125 1.125 0 001.587 1.595l3.454-3.553a3 3 0 000-4.242z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span><?php echo translate('Select files'); ?></span>
                                    </label>
                                    <span id="file-count" class="text-gray-600 text-xs ml-3"></span>
                                    <input id="file-upload" type="file" class="hiddenss" name="files" accept=".jpg, .png, .jpeg, .gif">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pm_side__overlay"></div>
        </div>
    </div>
</div>
            </div>
        </div>
    </div>
</div>




















<script>
document.getElementById("file-upload").addEventListener("change", function (event) {
    const files = event.target.files;
    const validExtensions = ["jpg", "png", "jpeg", "gif", "mpeg", "mp4", "avi", "mov", "wmv", "flv", "mkv"];
    const invalidFiles = [];
    const maxFilesAllowed = 10;

    if (files.length > maxFilesAllowed) {
        event.target.value = ""; // Сбрасываем значение input, чтобы файлы не загружались
        alert(`<?php echo translate('Maximum number of files to upload - '); ?> ${maxFilesAllowed}`);
        return;
    }

    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const fileExtension = file.name.split(".").pop().toLowerCase();

        if (!validExtensions.includes(fileExtension)) {
            invalidFiles.push(file.name);
        }
    }

    if (invalidFiles.length > 0) {
        event.target.value = ""; // Сбрасываем значение input, чтобы файлы не загружались
        alert(`<?php echo translate('Invalid files'); ?>: ${invalidFiles.join(", ")}`);
        return;
    }

    const validFiles = Array.from(files).filter((file) => validExtensions.includes(file.name.split(".").pop().toLowerCase()));
    document.getElementById("file-count").textContent = `<?php echo translate('Files selected'); ?>: ${validFiles.length}`;
});
</script>

<script>
    $messages = <?php echo json_encode($messages)?>;
    $me_id = <?php echo $_SESSION['user_id']?>;

    function checkForNewMessages() {
        $.ajax({
            url: "/?api&method=getMessages",
            method: 'POST',
            data: { chatId: <?php echo $_GET['id']?> },
            success: function(response) {
                const newMessages = JSON.parse(response);
                const unseenMessages = newMessages.filter(message => {
                    return !$messages.some(existingMessage => existingMessage.id === message.id);
                });

                if (unseenMessages.length > 0) {
                    $messages = $messages.concat(unseenMessages);
                    console.log(unseenMessages);
                    handleNewMessages(unseenMessages);
                }

                const deletedMessageIds = $messages.filter(message => !newMessages.some(newMsg => newMsg.id === message.id)).map(msg => msg.id);
                deletedMessageIds.forEach(deletedId => {
                    const elementToRemove = document.querySelector(`[data-message-id='${deletedId}']`);
                    if (elementToRemove) {
                        elementToRemove.remove();
                    }
                });
            }
        });
    }

    $currTime = new Date('<?php echo date("Y-m-d H:i:s")?>').getTime();
    $d = Date.now();
    $diffdate = $d - $currTime;

    function timeAgo(dateTime) {
        const monthNames = {
            1: '<?php echo translate('January'); ?>',
            2: '<?php echo translate('February'); ?>',
            3: '<?php echo translate('March'); ?>',
            4: '<?php echo translate('April'); ?>',
            5: '<?php echo translate('May'); ?>',
            6: '<?php echo translate('June'); ?>',
            7: '<?php echo translate('July'); ?>',
            8: '<?php echo translate('August'); ?>',
            9: '<?php echo translate('September'); ?>',
            10: '<?php echo translate('October'); ?>',
            11: '<?php echo translate('November'); ?>',
            12: '<?php echo translate('December'); ?>'
        };

        const time = new Date(dateTime);
        const month = monthNames[time.getMonth() + 1];
        const day = time.getDate();
        const year = time.getFullYear();
        const hour = time.getHours();
        const min = time.getMinutes();
        const date = `${day} ${month} ${year} ${hour}:${min < 10 ? '0' : ''}${min}`;
        var dif = new Date() - time - $diffdate;

        if (dif <= 59000) {
            return "<?php echo translate('just now'); ?>";
        } else if (dif / 60000 > 1 && dif / 60000 < 59) {
            return Math.round(dif / 60000) + " <?php echo translate('min. ago'); ?>";
        } else if (dif / 3600000 > 1 && dif / 3600000 < 23) {
            return Math.round(dif / 3600000) + " <?php echo translate('hour(s) ago'); ?>";
        } else if (dif / 86400000 > 1 && dif / 86400000 <= 5) {
            return Math.round(dif / 86400000) + " <?php echo translate('day(s) ago'); ?>";
        } else {
            return date;
        }
    }

    function handleNewMessages(newMessages) {
        console.log('New messages:', newMessages);

        for (let i = 0; i < newMessages.length; i++) {
            const message = newMessages[i];
            $class = "";
            if (message.sender == $me_id) {
                $class = 'pm_mine';
            } else {
                $class = 'pm_yours';
            }
            if (message.sender == -1) {
                $class = "system";
            }

            if (message.sender == 0) {
                message.username = "<span style='color: #ff0000;font-weight: 700;text-shadow: 0 0 4px red;'><?php echo translate('Admin'); ?></span>";
            }

            $answertext = "";
            if (message['answerUserId'] != -1) {
                $message_user_answer = message['answerUsername'];
                $answertext = '<div style="font-size: 14px">\
                                <i class="icon-quote-right" style="color: gray"></i> <span style="color: gray"><?php echo translate('Reply to user'); ?> <b>' + $message_user_answer + '</b></span>\
                            </div>';
            }
            message.message = message.message.replace(/photo:([^ ]+)/, '<br><br><img src="/uploads/messages/$1">');
            $(".pm_dialog__list").append('<li class="' +$class+ ' message" style="font-size:14px"  data-message-id="' + message.id + '" data-sender="' + message.sender + '">\
                <a href="?r=user&id='+message.sender+'" target="_blank" class="cover avatar" style="background-image: url(\'/uploads/avatars/'+message.avatar+'\');"></a>\
                <div class="pm_item_line">\
                    <div class="pm_item">\
                        ' + $answertext + '\
                        <div class="deleteMessage" data-message-id="' + message.id + '"><i class="icon-close"></i></div>\
                        <div class="pm_item__text ng-binding">'+message.message+'</div>\
                        <div class="pm_item__foot">\
                            <span class="ng-binding">'+message.username+'</span> <span  class="ng-binding updateDate" data-date="' + message.datetime + '">'+timeAgo(message.datetime)+'</span>\
                        </div>\
                    </div>\
                </div>\
            </li>');

            var container = $("#w");
            var scrollHeight = container.prop("scrollHeight");

            container.animate({
                scrollTop: scrollHeight * 2 // Умножаем на большое число для прокрутки вниз
            }, 300);
        }
    }

    function sendMessage() {
        const message = $('#message').val();
        const fileInput = document.getElementById('file-upload');
        const file = fileInput.files[0];

        const formData = new FormData();
        formData.append('chatId', <?php echo $_GET['id']?>);
        formData.append('message', message);
        if (file) {
            formData.append('image', file);
        }

        if (message.length < 1 && !file) return false;

        $("#f").find("button").addClass("sending");

        $("#send").show();
        $('#message').val("");
        fileInput.value = ''; // Очистка input после отправки
        document.getElementById("file-count").textContent = `<?php echo translate('Files selected'); ?>: 0`;
        $.ajax({
            url: "/?api&method=sendMessage",
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                console.log('Message sent:', response);
                $("#send").hide();
                $("#f").find("button").removeClass("sending");
            },
            error: function() {
                console.log("error");
                $("#f").find("button").removeClass("sending");
            }
        });
    }

    $("#f").on("submit", function(e) {
        e.preventDefault();
        sendMessage();
    });

    // Выполнение функции checkForNewMessages каждую секунду (1000 миллисекунд)
    setInterval(checkForNewMessages, 1000);
</script>


<style>
    .pm-open {
        opacity: 1;
        visibility: visible;
        margin-left: 0;
        background: #292a30;
        width: 100%;
        max-width: 100%;
    }
</style>
<script>
    $(".pm_side__btn").on("click", function() {
        $(".chat_listss").addClass("chat_listss-open");
        $("#content").parent().parent().hide();
    });

    setTimeout(function() {
        var container = $("#w");
        var scrollHeight = container.prop("scrollHeight");
        var height = container.height();

        container.animate({
            scrollTop: scrollHeight - height
        }, 500); // 500 milliseconds to scroll
    }, 1000);

    $("body").on("mouseout", ".message", function() {
        $sender = $(this).attr("data-sender");
        if(<?php echo $_SESSION['user_id']?> == $sender) {
            $(this).find(".deleteMessage").show();
        }
    });

    $("body").on("mouseleave", ".message", function() {
        $sender = $(this).attr("data-sender");
        if(<?php echo $_SESSION['user_id']?> == $sender) {
            $(this).find(".deleteMessage").hide();
        }
    });

    $("body").on("click", ".deleteMessage", function() {
        $messageid = $(this).attr("data-message-id");
        if (!confirm("<?php echo translate('Are you sure you want to delete?'); ?>")) return false;
        $.ajax({
            url: "?api&method=deleteMessage",
            method: 'POST',
            data: {id: $messageid},
            success: function(response) {
                // success logic
            },
            error: function() {
                // error handling
            }
        });
    });

    $('textarea').keypress(function(event) {
        if (event.which === 13) {
            event.preventDefault();
            sendMessage();
        }
    });

    setInterval(function() {
        const updateDate = document.querySelectorAll(".updateDate");
        updateDate.forEach(el => {
            el.textContent = timeAgo(el.getAttribute('data-date'));
        });
    }, 10000);
        $h = $("#d").height() - $(".pm_dialog__top").height() - $(".form_message").height() - 12;
        $("#pm_dialog").height($h);
    setInterval(function() {
        $h = $("#d").height() - $(".pm_dialog__top").height() - $(".form_message").height() - 12;
        $("#pm_dialog").height($h);
    },1000);
</script>
