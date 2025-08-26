import { AppDB } from "@/constants/database/appdb";
import { useAppDb } from "@/constants/database/useAppDb";
import { PSSLDatatableFilter, PSSLDatatableRowLimit, PSSLDatatableSource } from "@/constants/pssldatatableinterface";
import React from "react";
import Constants from 'expo-constants';
import AppFetch from "@/constants/appfetch";
import AppSecStorage from "@/constants/appsecstorage";
import AppConstants from "@/constants/appconstants";
import { useFocusEffect } from "expo-router";


export class StudentDAO implements PSSLDatatableSource {
  private db: AppDB;
  private static instance: StudentDAO | null = null;
  private Timer: number =0;
  private username: string | null = null;
  private password: string | null = null;
  public reload: boolean = false;
  public onReload?: any;
  private fetchcounter: number = 0;

  public static getInstance(): Promise<StudentDAO | null> {
    return new Promise<StudentDAO | null>((resolve, reject) => {
      if (!StudentDAO.instance) {
        StudentDAO.instance = new StudentDAO();
        AppDB.getInstance().then((db) => {
          StudentDAO.instance!.db = db;
          console.log("StudentDAO instance created with database connection.");
          StudentDAO.instance!.initializeTable()
          .then(()=>{
            console.log("Call Sentoapi");
            
            StudentDAO.instance?.sendToApi();
            if(StudentDAO.instance?.Timer == 0){
              StudentDAO.instance!.Timer = setInterval(() => {
                StudentDAO.instance?.sendToApi();
              },AppConstants.APIREFRESHTIME);
            }
            resolve(StudentDAO.instance);
          });
        }
        ).catch((error) => {
          console.error("Error creating StudentDAO instance:", error);
          reject(error);
        }
        );
      }else{
        console.log("Call Sentoapi");
        StudentDAO.instance?.sendToApi();
        
        if(StudentDAO.instance?.Timer == 0){
          StudentDAO.instance!.Timer = setInterval(() => {
            StudentDAO.instance?.sendToApi();
          },AppConstants.APIREFRESHTIME);
        }
        resolve(StudentDAO.instance);
      }
    });
  }

  private initializeTable(): Promise<void> {
    return new Promise((resolve,reject)=>{
      try {
        console.log("Initializing students table...");
        if (!this.db) {
          console.error('Database is not initialized');
          return;
        }
        this.db.createTable({
          name: 'students',
          columns: [
            { name: 'lid', type: 'INTEGER', primaryKey: true, autoIncrement: true },
            {name: 'id', type: 'INTEGER', notNull: false, unique: true},
            { name: 'fullname', type: 'TEXT', notNull: false },
            { name: 'username', type: 'TEXT', notNull: false, unique: true },
            { name: 'mobile', type: 'TEXT', notNull: false },
            { name: 'email', type: 'TEXT', notNull: false },
            { name: 'incollege', type: 'INTEGER', notNull: false, defaultValue: 0 },
            { name: 'password', type: 'TEXT', notNull: false },
            { name: 'createdat', type: 'TEXT', notNull: false },
            { name: 'updatedat', type: 'TEXT', notNull: false },
            { name: 'deletedat', type: 'TEXT', notNull: false },
            { name: 'uid', type: 'INTEGER', notNull: false },
            { name: 'needsync', type: 'INTEGER', notNull: false, defaultValue: 0 },
            { name: 'synctype', type: 'TEXT', notNull: false}
          ]
        })
        .then(() => {
          console.log('Students table created successfully');
          resolve();
        }
        ).catch((error) => {
          console.error('Error creating students table:', error);
          reject(error);
        }
        );
      } catch (error) {
        console.error('Error creating students table:', error);
        reject(error);
      }
    })
  }

  getData(filters?: PSSLDatatableFilter[], limit?: PSSLDatatableRowLimit): Promise<any[]>{
    return new Promise((resolve, reject) => {
      if (!this.db) {
        reject(new Error("Database connection not established"));
        return;
      }
      limit = limit || {limit: 100, offset: 0};

      this.db.select("students",null,filters?.map(filters => {
        return {
          column: filters.data,
          operator: filters.operator || '=',
          value: filters.value,
          value2: filters.value2
        };
      }
      ).concat([
        { column: "synctype", operator: '!=', value: 'delete', value2: '' },
      ]),[limit.limit, limit.offset]).then((data) => {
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
      this.db.insert("students", item).then(() => {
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
      item.needsync = 1;
      item.synctype = "edit";
      this.db.update("students", item, [{ column: "lid", operator: '=', value: item.lid }]).then(() => {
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
      item.needsync = 1;
      item.synctype = "delete";
      this.db.update("students", item, [{ column: "lid", operator: '=', value: item.lid }]).then(() => {
        resolve(item);
      }
      ).catch((error) => {
        console.error("Error deleting student data:", error);
        reject(error);
      }
      );
    });
  }

  async getCreds(){
    let uname = await AppSecStorage.instance.getItem("username");
    let pass = await AppSecStorage.instance.getItem("password");
    console.log("Retrieved credentials:", uname, pass);
    if(uname && pass){
      this.username = uname;
      this.password = pass;
    }else{
      this.username = null;
      this.password = null;
    }
  }

  private async sendToApi(){
    if(this.fetchcounter == 0){
      console.log("First fetch of students");
      
      this.fetchcounter += 1;
      return;
    }
    if(!this.username || !this.password)
      await this.getCreds();

    if(!this.username || !this.password){
      console.warn("Username or password not set, skipping API sync.");
      return;
    }
    // clearTimeout(this.Timer);
    let that = this;
    let waitTime = AppConstants.APIREFRESHTIME;
    console.log("wait Time:",waitTime);
    
    if (!waitTime || isNaN(waitTime)) {
      waitTime = 10000; // Default to 10 seconds if not set or invalid
    }
    console.log("Sending student data to API...");

    let nupdatedAt: String | undefined = undefined;

    that.db.select("settings",null,[
      { column: "key", operator: '=', value: 'studentlastupdated' }

    ]).then((lrow) => {
      console.log("Last updated setting fetched:", lrow);
      that.db.select("students",null,[
        { column: "id", operator: "isnull", value: "" }
      ],[100,0]). then((rows) => {
        // console.log(rows);

        let reqData:{data?:any,updatedat?:string,markedfordelete?:any} = {
          data: rows
        }
        if(lrow && lrow.length > 0){
          reqData['updatedat'] = lrow[0].value;
        }

        that.db.select("students",null,[
          { column: "needsync", operator: '=', value: 1 },
          { column: "synctype", operator: '!=', value: 'delete' }
        ]).then((syncRows) => {
          if(syncRows && syncRows.length > 0){
            reqData.data = reqData.data.concat(syncRows);
          }
          that.db.select("students",null,[
            { column: "needsync", operator: '=', value: 1 },
            { column: "synctype", operator: '=', value: 'delete' }
          ]).then((deleteRows) => {
            if(deleteRows && deleteRows.length > 0){
              reqData.markedfordelete = deleteRows;
            }
            console.log("Request data prepared for API:", reqData);

            AppFetch.instance.post("v1/schoolregister?action=syncapi", reqData,{
              'xclient': `${this.username}:${this.password}`,
            }).then(async (response) => {
              console.log("Student data sent to API successfully:", response);
              let needreload = false;
              if(response.success){

                for (let iidx = 0; iidx < response.yourdata.length; iidx++) {
                  const item = response.yourdata[iidx];
                  try {
                    if(item.id && item.id > 0){
                      needreload = true;
                      await that.db.update("students", {id: item.id,uid:item.uid,needsync:0}, [{ column: "lid", operator: '=', value: item.lid }]);
                      console.log(`Updated student with lid: ${item.lid}`);
                    }
                  } catch (error) {
                    console.log("Error updating student",error);
                  }
                }

                let extData = [];
                if(response.data.length > 0){
                  let ids = response.data.map(x=>x.id);
                  let dt = await that.db.select("students",null,[
                    {
                      column: 'id',
                      operator:'IN',
                      value:ids
                    }
                  ])

                  console.log("Data From IN selection",dt);
                  extData = dt.map(x=>x.id);
                  
                }

                for (let iidx = 0; iidx < response.data.length; iidx++) {
                  const item = response.data[iidx];
                  if(item.id && item.id > 0){
                    needreload = true;
                  }
                  if(nupdatedAt && item.updatedat && new Date(item.updatedat) > new Date(nupdatedAt)){
                    nupdatedAt = item.updatedat;
                  }else if(!nupdatedAt && item.updatedat){
                    nupdatedAt = item.updatedat;
                  }
                  try {
                    if(!extData.includes(item.id)){
                      await that.db.insert("students", {
                        id: item.id || null,
                        fullname: item.fullname || null,
                        username: item.username || null,
                        mobile: item.mobile || null,
                        email: item.email || null,
                        incollege: item.incollege || 0,
                        password: item.password || null,
                        createdat: item.createdat || new Date().toISOString(),
                        updatedat: item.updatedat || new Date().toISOString(),
                        deletedat: item.deletedat || null,
                        uid: item.uid || null,
                        synctype: item.synctype || null,
                      });
                      console.log(`inserted student with id: ${item.id}`);
                    }else{
                      await that.db.update("students", {
                        id: item.id || null,
                        fullname: item.fullname || null,
                        username: item.username || null,
                        mobile: item.mobile || null,
                        email: item.email || null,
                        incollege: item.incollege || 0,
                        password: item.password || null,
                        createdat: item.createdat || new Date().toISOString(),
                        updatedat: item.updatedat || new Date().toISOString(),
                        deletedat: item.deletedat || null,
                        uid: item.uid || null,
                        synctype: item.synctype || null,
                      }, [{ column: "id", operator: '=', value: item.id }])
                      console.log(`Updated student with id: ${item.id}`);
                    }
                  } catch (error) {
                    console.log("errors saving new student",error);
                  }
                }

                if(needreload){
                  console.log("required reload");
                  console.log(that);
                  that.reload = true;
                  if(that.onReload){
                    console.log("Calling reload");
                    
                    that.onReload();
                  }
                }
                if(nupdatedAt){
                  if(lrow && lrow.length > 0){
                    that.db.update("settings", {value: nupdatedAt}, [{ column: "key", operator: '=', value: 'studentlastupdated' }]).then(() => {
                      console.log("Updated last updated setting with new date:", nupdatedAt);
                    }).catch((error) => {
                      console.error("Error updating last updated setting:", error);
                    });
                  }else{
                    that.db.insert("settings", {key: 'studentlastupdated', value: nupdatedAt}).then(() => {
                      console.log("Inserted new last updated setting with date:", nupdatedAt);
                    }).catch((error) => {
                      console.error("Error inserting last updated setting:", error);
                    });
                  }
                }
              }else{
                if(response.error && response.error.length > 0){
                  console.error("API Error:", response.error);
                }else{
                  console.warn("API response indicates no changes or no data to sync.");
                }
              }
              
            }).catch((error) => {
              console.error("Error sending student data to API:", error);
            });
          }
          );
        });
      }
      ).catch((error) => {
        console.error("Error fetching student data for API:", error);
      }
      );
    }).catch((error) => {
      console.error("Error fetching last updated setting:", error);
    });
  }
  public clean(){
    if(this.Timer){
      clearInterval(this.Timer);
      this.Timer = 0;
      console.log("StudentDAO timer cleared.");
    }
  } 

  public getTotalRecords(): Promise<number>{
    console.log("Getting total students");
    
    return new Promise((resolve,reject)=>{
      try {
        if (!this.db) {
          reject(new Error("Database connection not established"));
          return;
        }
        this.db.count("students").then((rw: number)=>{
          console.log(`total students:`,rw);
          resolve(rw)
        });
      } catch (error) {
        reject(error);
      }
    })
  }

}

export const useStudentDAO = (): StudentDAO | null => {
  const [studentDAO, setStudentDAO] = React.useState<StudentDAO | null>(null);
  useFocusEffect(React.useCallback(() => {
    let mounted = true;

    StudentDAO.getInstance()
      .then((dao) => {
        if (mounted) {
          setStudentDAO(dao);
        }
      })
      .catch((error) => {
        console.error("Error initializing StudentDAO:", error);
        if (mounted) {
          setStudentDAO(null);
        }
      });
    return () => {
      if (studentDAO) {
        studentDAO.clean();
      }
      mounted = false;
    };
  }
  , [studentDAO]));
  return studentDAO;
};


