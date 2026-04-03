import axios from 'axios';
const ApiService = {
    post(url, data) {
        return axios.post(url, data)
    },
    get(url) {
        return axios.get(url, {})
    },
    put(url, data) {
        return axios.put(url, data)
    },
}

export default ApiService