module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            height: {
                smallImage: "14.5rem",
                bigImage: "30rem",
            },
            colors: {
                orange: "#F7932B",
                green: "#083A5E",
                greenHover: "#0EAD4A",
                lightBlue: "#E2EFF6",
                customBlue: "#1072BA",
                dropdownBlue: "#286282",
                blueHover: "#2298EC",
                darkBlue: "#062A43s",
            },
            fontFamily: {
                Nunito: ["Nunito", "sans-serif"],
            },
        },
    },
    plugins: []
};
