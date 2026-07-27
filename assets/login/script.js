$(document).ready(function(){

    var icon = ["fa-solid fa-database","fa-solid fa-cloud-arrow-down","fa-solid fa-globe"];
    var text = ["ساخت دیتابیس","خدمات هاست و دومین","طراحی ویب سایت"];

    $(".item_icon").html('<i class="'+ icon[0] +'"></i>');
    $(".item_text").html(text[0]);
    $("input[value="+0+"]").parent().addClass("active_bullet");

    var it = 1;
    function slider(){
        $(".item_icon").html('<i class="'+ icon[it] +'"></i>');
        $(".item_text").html(text[it]);
        $("input[type=hidden]").parent().removeClass("active_bullet");
        $("input[value="+it+"]").parent().addClass("active_bullet");
        if(it == icon.length-1){
            it = 0;
        } else {
            it++;
        }
    }
    var repeat = setInterval(slider,3000);

    $(".bullet > div").click(function(){
        it = $(this).find("input").val();
        slider();
    })
    
})