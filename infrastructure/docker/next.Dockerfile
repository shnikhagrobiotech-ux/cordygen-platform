FROM node:24-alpine
ARG APP
ARG PORT
ENV APP=$APP PORT=$PORT
WORKDIR /repo
COPY package.json package-lock.json ./
COPY apps ./apps
COPY packages ./packages
RUN npm ci --ignore-scripts
WORKDIR /repo/apps/$APP
RUN npm run build
EXPOSE $PORT
CMD ["sh", "-c", "npm run start"]
