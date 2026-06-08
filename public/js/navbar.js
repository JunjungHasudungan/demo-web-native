const { createApp } = Vue;

createApp({
    data() {
        return {
            showMenu: false
        }
    },

    methods: {
        testing() {
            console.log('testing');
        }
    }
}).mount('#app');