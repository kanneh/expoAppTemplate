import { Platform } from "react-native";
import AppConstants from "./appconstants";

export default class AppFetch {
    public static instance = new AppFetch();
    private APIBASE: string = AppConstants.APIBASE;
    private latestTokenRefresh: number = 0;
    private token: string = '';

    public async postAsync (url:string,data: any,hearder: object={},jsonresponse:boolean = true) {
        if(Platform.OS === 'android' || Platform.OS === 'ios'){ 
            this.APIBASE = AppConstants.APIBASEMOBILE;
        }
        return fetch(this.APIBASE + url, {
            method: 'POST',
            headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${this.token}`,
            ...hearder
            },
            credentials: 'include',
            mode: 'cors',
            body: JSON.stringify(data),
        });
    }

    public async post (url:string,data: any,hearder: object={},jsonresponse:boolean = true) {
        try {
            if(Platform.OS === 'android' || Platform.OS === 'ios'){ 
                this.APIBASE = AppConstants.APIBASEMOBILE;
            }
            // console.log((Date.now() - this.latestTokenRefresh));
            
            if (!this.token || (Date.now() - this.latestTokenRefresh) >= 0) { // Refresh token every hour
                await this.refreshToken();
            }
            let resp = await fetch(this.APIBASE + url, {
                method: 'POST',
                headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${this.token}`,
                ...hearder
                },
                credentials: 'include',
                mode: 'cors',
                body: JSON.stringify(data),
            });
            // if (!resp.ok) {
            //     throw new Error(`HTTP error! status: ${resp.status}`);
            // }
            if(jsonresponse){
                return await resp.json();
            }
            return resp;
        } catch (error) {
            console.error(`Error in POST request to ${url} ${this.token}:`, error);
            throw error;
            
        }
        
    }

    private async refreshToken() {
        try {
            const response = await fetch(this.APIBASE + 'admin/login/', {
                method: 'POST',
                headers: {
                'Content-Type': 'application/json',
                },
                body: JSON.stringify({ username: 'admin', password: 'admin' }),
            });
            // console.log(response);
            
            if (!response.ok) {
                throw new Error('Failed to refresh token');
            }
            const data = await response.json();
            if (!data.token) {
                throw new Error('No token received');
            }
            this.token = data.token;
            // console.log('Token refreshed successfully:', this.token);
            this.latestTokenRefresh = Date.now()+ 1800000; // Set to expire in 1 hour
        } catch (error) {
            console.error(`Error refreshing token: ${this.APIBASE}admin/login/`, error);
        }
    }
}