$(document).ready(function () {
    loadFormAfterDelay();
});

function isLogin(){
    return $.ajax({
        url : '../public/globalservices/isLogin.php',
        type: 'POST',
        dataType:'json'}).then(response=> {return response== 'success'})
                         .catch(()=> { return false});
}

function loadFormAfterDelay() {
    spinnerContainer = document.getElementById('spinner');
    isLogin().then(islogin=>{
        if(islogin){
            setTimeout(()=>{
                loadform();
            },5000)
        }else{
            toastr.error('please login.', 'Error');
            spinnerContainer.innerHTML = `
                <p style="color: red;">
                    Operation Timed Out. Please log in.
                </p>
            `;
        }
    })
}
function loadform(){
    console.log("load forms initialized");
    window.location.href = 'form.php'
}

