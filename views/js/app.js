import Alpine from 'alpinejs';
import axios from 'axios';
import { themeState } from './alpine_states/theme_store';
import { Toast } from './utils/toast_utils';
import * as GeneralHelper from './utils/general_utils';
import dayjs from 'dayjs';
import relativeTime from 'dayjs/plugin/relativeTime';
import Quill from 'quill';

dayjs.extend(relativeTime);

window.Alpine = Alpine;
Alpine.store('theme', themeState);

window.axios = axios;
window.Toast = Toast;
window.GeneralHelper = GeneralHelper;
window.dayjs = dayjs;
window.Quill = Quill;
