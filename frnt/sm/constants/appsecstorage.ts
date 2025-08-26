import * as SecureStore from 'expo-secure-store';
import SessionStorage from 'react-native-session-storage';
import { Platform } from 'react-native';

export default class AppSecStorage {
    public static instance = new AppSecStorage();

    public async getItem(key: string): Promise<string | null> {
        try {
            if(Platform.OS === 'web') {
                return SessionStorage.getItem(key)?.toString() || null;
            }
            return await SecureStore.getItemAsync(key);
        } catch (error) {
            console.error(`Error getting item with key ${key}:`, error);
            return null;
        }
    }
    public async setItem(key: string, value: string): Promise<void> {
        try {
            if(Platform.OS === 'web') {
                SessionStorage.setItem(key, value);
                return;
            }
            await SecureStore.setItemAsync(key, value);
        } catch (error) {
            console.error(`Error setting item with key ${key}:`, error);
        }
    }
}