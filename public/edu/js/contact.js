$(".add_ms").click(function(e){



    let name = $("._name").val() ;
    let phone = $("._phone").val() ;
    let email = $("._email").val() ;
    let ms = $("._ms").val() ;
    let _token = $("._token").val() ;

    if(! name ){
        $("._name").attr('placeholder' , 'الرجاء ادخال اسمك الكامل')
    }


        if(! email ){
        $("._email").attr('placeholder' , 'الرجاء ادخال بريدك الالكتروني ')
    }


        if(! phone ){
        $("._phone").attr('placeholder' , 'الرجاء ادخال رقم الهاتف الخلوي ')
    }

        if(! ms ){
        $("._ms").attr('placeholder' , 'الرجاء ادخال رسالتك  ')
    }



    if(name && email && phone && ms ){

        $.ajax({
            url : "ms_store" ,
            method : "POST" ,
            data : {
                _token : _token ,
                name : name ,
                email : email ,
                phone : phone ,
                ms : ms
            } ,
            success:function(x){
                // console.log(x);
                $('.call').html(x) ;

                $("._name").val('') ;
                $("._email").val('') ;
                $("._ms").val('') ;
                $("._phone").val('') ;

                setTimeout(() => {

                    $('.call').html("املأ النموذج وسنتواصل معك في اقؤبتوقا ") ;
                }, 5000);

            } ,
            error:function(error){
                console.log(error);

            }
        }) ;

    }



}) ;
