import './bootstrap';
import { createApp } from 'vue';
import App from './App.vue';

const mountPoint = document.getElementById('vue-app');

if (mountPoint) {
	createApp(App, {
		page: mountPoint.dataset.page || 'shop',
		userName: mountPoint.dataset.userName || '',
		userRole: mountPoint.dataset.userRole || '',
	}).mount(mountPoint);
}
