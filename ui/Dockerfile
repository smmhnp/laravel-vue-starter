# build stage
FROM node:26.12.1 AS build-stage
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# production stage
FROM nginx:1.30.6 AS production-stage
COPY --from=build-stage /app/dist /usr/share/nginx/html
COPY default.conf /config/nginx/site-confs/default.conf
EXPOSE 80