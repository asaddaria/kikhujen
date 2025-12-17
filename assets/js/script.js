document.addEventListener("DOMContentLoaded", function() {
    console.log("কি খুঁজেন? সাইটটি প্রস্তুত।");
    
    // সার্চ বাটনে ক্লিক করলে একটি মেসেজ দেখানোর উদাহরণ
    const searchBtn = document.querySelector('.btn-primary');
    if(searchBtn) {
        searchBtn.addEventListener('click', function() {
            const input = document.querySelector('input').value;
            if(input) {
                alert("আপনি খুঁজছেন: " + input);
            }
        });
    }
});