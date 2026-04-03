export function UCNGenerate(length) {
    let result = '';
    const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    const charactersLength = characters.length;
    let counter = 0;
    while (counter < length) {
        result += characters.charAt(Math.floor(Math.random() * charactersLength));
        counter += 1;
    }
    return result;
}

export function initReadMore(element) {
    var content = element.html();
    var maxLength = 100;

    if (content.length > maxLength) {
        var shortContent = content.substring(0, maxLength);
        var longContent = content.substring(maxLength);

        element.html(shortContent + '<span class="read-more-content">' + longContent + '</span>' + '<br><a href="#" class="read-more-link">Read more</a>');

        var readMoreLink = element.find('.read-more-link');
        var readMoreContent = element.find('.read-more-content');

        readMoreContent.hide();

        readMoreLink.click(function (e) {
            e.preventDefault();
            readMoreContent.slideToggle();
            readMoreLink.text(function () {
                return readMoreContent.is(":visible") ? "Read less" : "Read more";
            });

            if (readMoreContent.is(":visible")) {
                // Scroll to the expanded content
                $('html, body').animate({
                    scrollTop: element.offset().top
                }, 500);
            }
        });
    }
}