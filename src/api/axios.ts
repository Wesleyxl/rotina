import axios from 'axios'

const DEFAULT_BASE = 'http://localhost:8000'
// const DEFAULT_BASE = "http://localhost:8000";

export const axiosServices = axios.create({
  baseURL: DEFAULT_BASE,
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
})
