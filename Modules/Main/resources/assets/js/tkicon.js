import iconList from "./icon.js";
function IconParser(){
    let iconElements = document.querySelectorAll('i.tkicon');

    iconElements.forEach(iconElement => {
        let iconSelector = iconElement.classList
        let iconClass = iconElement.getAttribute('icon-class') ?? ''
        let strokeWidth = iconElement.getAttribute('stroke-width') ?? '1'
        let title = iconElement.getAttribute('icon-title') ?? ''

        iconSelector.forEach(item => {
            if (iconList[item]) {
                let sizeAttr = iconElement.getAttribute('size') ? iconElement.getAttribute('size') : 24;
                let viewSize = iconElement.getAttribute('view-box') ? iconElement.getAttribute('view-box') : '0 0 24 24';
                iconElement.innerHTML =
                    `<svg  xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' x='0px' y='0px'  viewBox="${viewSize}" xml:space='preserve' width="${sizeAttr}" height="${sizeAttr}" stroke-width="${strokeWidth}px" class="${iconClass}">`
                    + iconList[item] + `</svg>`
            }
        });
    });

}

IconParser();
