const form = document.querySelector('form');

if(form){
    form.addEventListener('submit', function(event) {
        const nameInput = document.getElementById('name');

        if(nameInput && nameInput.tagName === 'INPUT'){
            const name = nameInput.value;
            const companyName = document.getElementById('companyName').value;
            const email = document.getElementById('email').value;
            const age = document.getElementById('age').value;
            const message = document.getElementById('message').value;

            if (name === "" || companyName === "" || email === "" || age === "" || message === "") {
                event.preventDefault();
                alert('必須項目が未入力です。入力内容をご確認ください。');
                return;
            }

        } else{
            const rows = document.querySelectorAll('table tr td');

            if(rows.length === 5){
                const name = rows[0].innerText.trim();
                const companyName = rows[1].innerText.trim();
                const email = rows[2].innerText.trim();
                const age = rows[3].innerText.trim();
                const message = rows[4].innerText.trim();

                const msg = "下記の内容を本当に送信しますか？\n\n" +
                            "お名前➡️ " + name + "\n" +
                            "会社名➡️ " + companyName + "\n" +
                            "メールアドレス➡️ " + email + "\n" +
                            "年齢➡️ " + age + "\n" +
                            "お問い合わせ内容➡️ " + message;

                if (!confirm(msg)) { 
                    event.preventDefault(); 
                }
            }
        }
    });
}

const colorBtn = document.getElementById('color-btn');
const color = ["blue","red","yellow","gray"];
let colorIndex = 0;

if(colorBtn){
    colorBtn.addEventListener('click', function(){        
        document.querySelector('footer').style.backgroundColor = color[colorIndex];

        colorIndex++;
        if(colorIndex === 4){
            colorIndex = 0;
        }
        return;
    });
}