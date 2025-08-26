import { AppDB } from "@/constants/database/appdb";
import { useAppDb } from "@/constants/database/useAppDb";
import { PSSLDatatableFilter, PSSLDatatableRowLimit, PSSLDatatableSource } from "@/constants/pssldatatableinterface";
import React from "react";
import Constants from 'expo-constants';
import AppFetch from "@/constants/appfetch";
import AppSecStorage from "@/constants/appsecstorage";


class SettingsDAO implements PSSLDatatableSource {
  private db: AppDB;
  private static instance: SettingsDAO | null = null;
  private Timer: number =0;
  private username: string | null = null;
  private password: string | null = null;
  public reload: boolean = false;

  public static getInstance(): Promise<SettingsDAO | null> {
    return new Promise<SettingsDAO | null>((resolve, reject) => {
      if (!SettingsDAO.instance) {
        SettingsDAO.instance = new SettingsDAO();
        AppDB.getInstance().then((db) => {
            console.log("AppDB returned");
          SettingsDAO.instance!.db = db;
          console.log("SettingsDAO instance created with database connection.");
          SettingsDAO.instance!.initializeTable()
            .then(() => {
                console.log("SettingsDAO table initialized successfully.");
                resolve(SettingsDAO.instance);
            }
            ).catch((error) => {
                console.error("Error initializing SettingsDAO table:", error);
                reject(error);
            });
        }
        ).catch((error) => {
          console.error("Error creating SettingsDAO instance:", error);
          reject(error);
        });
      }else{
        resolve(SettingsDAO.instance);
      }
    });
  }

  private initializeTable(): Promise<void> {
    return new Promise<void>((resolve, reject) => {
        try {
        console.log("Initializing settings table...");
        if (!this.db) {
            console.error('Database is not initialized');
            reject(new Error('Database is not initialized'));
            return;
        }
        
        this.db.createTable({
            name: 'settings',
            columns: [
            { name: 'lid', type: 'INTEGER', primaryKey: true, autoIncrement: true },
            { name: 'key', type: 'TEXT', notNull: true, unique: true },
            { name: 'value', type: 'TEXT', unique: false, notNull: false }
            ]
        })
        .then(() => {
            console.log("Settings table created successfully.");
            resolve();
        })
        .catch((error) => {
            console.error("Error creating settings table:", error);
            reject(error);
        });
        } catch (error) {
        console.error('Error initializing SettingsDAO:', error);
        reject(error);
        }
    });
  }

  getData(filters?: PSSLDatatableFilter[], limit?: PSSLDatatableRowLimit): Promise<any[]>{
    return new Promise((resolve, reject) => {
      if (!this.db) {
        reject(new Error("Database connection not established"));
        return;
      }
      limit = limit || {limit: 100, offset: 0};

      this.db.select("settings",null,filters?.map(filters => {
        return {
          column: filters.data,
          operator: filters.operator || '=',
          value: filters.value,
          value2: filters.value2
        };
      }
      ),[limit.limit, limit.offset]).then((data) => {
        resolve(data);
      }
      ).catch((error) => {
        console.error("Error fetching student data:", error);
        reject(error);
      }
      );

    });
  }
  addData(item: any): Promise<any>{
    return new Promise((resolve, reject) => {
      if (!this.db) {
        reject(new Error("Database connection not established"));
        return;
      }
      this.db.insert("settings", item).then(() => {
        resolve(item);
      }
      ).catch((error) => {
        console.error("Error adding student data:", error);
        reject(error);
      }
      );
    });
  }
  editData(item: any): Promise<any>{
    return new Promise((resolve, reject) => {
      if (!this.db) {
        reject(new Error("Database connection not established"));
        return;
      }
      this.db.update("settings", item, [{ column: "lid", operator: '=', value: item.lid }]).then(() => {
        resolve(item);
      }
      ).catch((error) => {
        console.error("Error editing student data:", error);
        reject(error);
      }
      );
    });
  }
  deleteData(item: any): Promise<any>{
    return new Promise((resolve, reject) => {
      if (!this.db) {
        reject(new Error("Database connection not established"));
        return;
      }
      this.db.delete("settings", [{ column: "lid", operator: '=', value: item.lid }]).then(() => {
        resolve(item);
      }
      ).catch((error) => {
        console.error("Error deleting student data:", error);
        reject(error);
      }
      );
    });
  }
  public clean(){
    if(this.Timer){
      clearTimeout(this.Timer);
      this.Timer = 0;
      console.log("SettingsDAO timer cleared.");
    }
  } 

}

export const useSettingsDAO = (): SettingsDAO | null => {
  const [settingsDAO, setSettingsDAO] = React.useState<SettingsDAO | null>(null);
  React.useEffect(() => {
    let mounted = true;

    SettingsDAO.getInstance()
      .then((dao) => {
        if (mounted) {
          setSettingsDAO(dao);
        }
      })
      .catch((error) => {
        console.error("Error initializing SettingsDAO:", error);
        if (mounted) {
          setSettingsDAO(null);
        }
      });
    return () => {
      if (settingsDAO) {
        settingsDAO.clean();
      }
      mounted = false;
    };
  }
  , []);
  return settingsDAO;
};


